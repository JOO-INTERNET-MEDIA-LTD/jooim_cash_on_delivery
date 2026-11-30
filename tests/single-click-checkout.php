<?php
require __DIR__.'/checkout.php';
$initialCount=$count;
list($controller,$module,$cart,$context)=checkoutFixture();
$beforeItems=$cart->items;$beforePrices=SpecificPrice::$prices;
$options=$module->hookPaymentOptions(array('cart'=>$cart));$option=$options[0];
check($cart->items===$beforeItems&&SpecificPrice::$prices===$beforePrices,'Rendering COD leaves cart and all other payment totals unchanged');
check(strpos($option->label,'4.00 EUR')!==false,'Nominal fee is disclosed next to COD before ordering');
check($option->action==='module/payment','Core checkout submits directly to payment action');
$inputs=$option->getInputs();
check(array_column($inputs,'type')===array('hidden','hidden','hidden'),'Native payment inputs are hidden, with no extra submit button');
check(array_keys(array_column($inputs,'value','name'))===array('confirm_cod','cod_token','quote_signature'),'Native core form contains complete direct POST authorization');
$source=file_get_contents(__DIR__.'/../views/templates/front/payment.tpl');
check(!preg_match('/<form|<button|extends file=|cod_back|cod_total/',$source),'Additional information is inline content, no module confirmation page/form/button');
check(checkoutRedirect($controller)==='order-confirmation'&&$module->validationCalls===1,'One core payment form POST creates order and redirects directly to native confirmation');
list($controller,$module,$cart)=checkoutFixture();$before=$cart->items;
$_SERVER['REQUEST_METHOD']='GET';Tools::$input=array();
$controller->postProcess();
try{$controller->initContent();check(false,'GET must redirect');}catch(JooimCodTestRedirect $e){check($e->getMessage()==='order'&&$cart->items===$before&&$module->validationCalls===0,'Direct URL GET cannot prepare fees, render another confirmation or create order');}
list($controller,$module,$cart)=checkoutFixture();Tools::$input['amount']='0.01';
check(checkoutRedirect($controller)==='order-confirmation'&&abs($module->validatedTotal-34)<0.000001,'Browser-supplied amount is ignored');
list($controller,$module,$cart,$context)=checkoutFixture();$cart->discounts=array(array('id_cart_rule'=>1,'obj'=>new CartRule()));
$cart->discounts[0]['obj']->reduction_percent=10;refreshCheckoutInputs($controller,$context);$cart->totalChangesAfterFee=true;
check(checkoutRedirect($controller)==='order'&&$module->validationCalls===0,'Native total above signed cart plus fee is rejected even with coupons');
echo 'PASS: '.($count-$initialCount).' single-click/no-extra-page/authorization regression checks.'.PHP_EOL;
