<?php
/** Native calculation is independently exercised by native-calculations.php. These tests verify actual controller flow. */
require __DIR__.'/amount-limits.php';
$initialCount=$count;
function testCoupon($percent=0,$amount=0,$shipping=false) {
    $rule=new CartRule();$rule->reduction_percent=$percent;$rule->reduction_amount=$amount;$rule->free_shipping=$shipping;
    return array('id_cart_rule'=>1,'obj'=>$rule);
}
function confirmCoupon($controller,$context) {
    refreshCheckoutInputs($controller,$context);
}
list($controller,$module,$cart,$context)=limitFixture();
$cart->items[99]=20;$cart->discounts=array(testCoupon(25));
check($module->quote($cart)!==null,'Percentage coupon leaves products exactly at minimum');
$cart->discounts[0]['obj']->reduction_percent=26;
check($module->quote($cart)===null,'Percentage coupon makes products fall below minimum');
$cart->discounts=array(testCoupon(0,5));check($module->quote($cart)!==null,'Amount coupon leaves products exactly at minimum');
$cart->discounts[0]['obj']->reduction_amount=5.01;check($module->quote($cart)===null,'Amount coupon takes products below minimum');
$cart->items[99]=120;$cart->discounts=array(testCoupon(0,20));check($module->quote($cart)!==null,'Maximum uses discounted merchandise');
$cart->discounts=array(testCoupon(0,0,true));$cart->items[99]=15;$cart->shipping=20;
near($module->quote($cart)['total_before'],15,'Free shipping coupon removes transport from full baseline');
$cart->items[99]=14.99;check($module->quote($cart)===null,'Free shipping cannot raise discounted merchandise eligibility');
foreach(array(array(10,0,30.6),array(0,5,29)) as $case) {
    list($controller,$module,$cart,$context)=limitFixture();
    $cart->discounts=array(testCoupon($case[0],$case[1]));
    confirmCoupon($controller,$context);
    check(!isset($cart->items[88]),'Payment option rendering does not insert fee or change another payment total');
    check(isset(Tools::$input['quote_signature'],Tools::$input['cod_token']),'Native checkout form carries signed authorization and CSRF');
    check(checkoutRedirect($controller)==='order-confirmation' && $module->validationCalls===1 && isset($cart->items[88]),'Coupon checkout creates one native order including service detail');
    near($module->validatedTotal,$case[2],'Payment validation uses exactly the displayed native total');
}
foreach(array('amount','expired','removed','added') as $change) {
    list($controller,$module,$cart,$context)=limitFixture();
    $cart->discounts=array(testCoupon(10));confirmCoupon($controller,$context);
    if($change==='amount'){$cart->discounts[0]['obj']->reduction_percent=11;}
    if($change==='expired'){$cart->discounts[0]['obj']->valid=false;}
    if($change==='removed'){$cart->discounts=array();}
    if($change==='added'){$other=testCoupon(0,1);$other['obj']->id=2;$cart->discounts[]=$other;}
    check(checkoutRedirect($controller)==='order'&&$module->validationCalls===0&&!isset($cart->items[88]),'Changed/invalid coupon rejects confirmation and removes pending fee: '.$change);
}
list($controller,$module,$cart,$context)=limitFixture();
$cart->discounts=array(testCoupon(10));confirmCoupon($controller,$context);$module->failValidation=true;
check(checkoutRedirect($controller)==='order'&&!isset($cart->items[88])&&!Order::$ordered,'Native order validation failure cleans coupon-adjusted fee');
$cart->discounts[0]['obj']->valid=false;
check($module->quote($cart)===null,'Expired coupon is not offered as valid COD');
$cart->discounts[0]['obj']->valid=true;$items=$cart->items;$beforeContext=$context->cart;
$module->quote($cart);
check($context->cart===$beforeContext&&$cart->items===$items,'Quote restores original context and never changes products');
list($controller,$module,$cart,$context)=limitFixture();
$before=$cart->items;$context->customer->id=2;
try { $controller->initContent();check(false,'Foreign confirmation must redirect'); }
catch(JooimCodTestRedirect $e) { check($e->getMessage()==='order'&&$cart->items===$before,'GET confirmation authenticates ownership before changing pending fee'); }
echo 'PASS: '.($count-$initialCount).' coupon eligibility/checkout/security checks (infrastructure doubles).'.PHP_EOL;
