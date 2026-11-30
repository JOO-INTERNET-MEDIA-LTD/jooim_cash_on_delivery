<?php
/** Guest/login entrance regression: native PS8/9 auth-gate semantics, otherwise infrastructure doubles. */
require __DIR__.'/checkout.php';
$initialCount=$count;
#[AllowDynamicProperties]
class CodSessionCustomer {
    public $id=1,$secure_key,$logged=false,$is_guest=true;
    public function isLogged() { return $this->logged && !$this->is_guest; }
}
// Control proves auth=true rejects a guest even if the obsolete guestAllowed flag is true.
$guard=new ModuleFrontController();$guard->auth=true;$guard->guestAllowed=true;
$guard->context=(object) array('customer'=>new CodSessionCustomer());
try { $guard->init();check(false,'Native authentication gate should reject guest'); }
catch(JooimCodTestRedirect $e) { check($e->getMessage()==='authentication','Native auth=true ignores obsolete guestAllowed'); }
foreach(array(false,true) as $registered) {
    list($controller,$module,$cart,$context)=checkoutFixture();
    $customer=new CodSessionCustomer();$customer->secure_key=$cart->secure_key;
    $customer->logged=$registered;$customer->is_guest=!$registered;$context->customer=$customer;
    $controller->init();
    refreshCheckoutInputs($controller,$context);
    check(checkoutRedirect($controller)==='order-confirmation' && $module->validationCalls===1 && Order::$ordered,
        $registered?'Registered customer completes COD':'Guest completes COD without a registration/login redirect');
}
foreach(array('anonymous','foreign','key') as $case) {
    list($controller,$module,$cart,$context)=checkoutFixture();$before=$cart->items;
    $customer=new CodSessionCustomer();$customer->secure_key=$cart->secure_key;$context->customer=$customer;
    if($case==='anonymous'){$customer->id=0;}
    if($case==='foreign'){$customer->id=2;}
    if($case==='key'){$customer->secure_key=hash('sha256','wrong-synthetic-session');}
    $controller->init();
    try{$controller->initContent();check(false,'Unowned GET must fail');}
    catch(JooimCodTestRedirect $e){check($e->getMessage()==='order' && $cart->items===$before,'Guest GET ownership denied before mutation: '.$case);}
    check(checkoutRedirect($controller)==='order' && $module->validationCalls===0 && !Order::$ordered,
        'Guest POST ownership denied: '.$case);
}
echo 'PASS: '.($count-$initialCount).' guest/registered/unauthorized session regression checks (core auth gate with infrastructure doubles).'.PHP_EOL;
