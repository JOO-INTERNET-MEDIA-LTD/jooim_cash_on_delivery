<?php
/** Product-only eligibility against the real quote/controller paths; infrastructure is synthetic. */
require __DIR__.'/checkout.php';
$initialCount=$count;
function limitFixture($minimum=15,$maximum=100) {
    $fixture=checkoutFixture();
    $rules=JooimCodShopSettings::read('JOOIM_COD_RULES',1);
    $rules[0]['minimum']=$minimum;$rules[0]['maximum']=$maximum;$rules[0]['free_from']=0;$rules[0]['currencies']=array(1,3);
    JooimCodShopSettings::write('JOOIM_COD_RULES',$rules,1);
    return $fixture;
}
list($controller,$module,$cart)=limitFixture();
$cart->items[99]=10;$cart->shipping=8;$cart->wrapping=4;
check($module->quote($cart)===null && $module->hookPaymentOptions(array('cart'=>$cart))===array(),'10 EUR products do not offer COD at a 15 EUR minimum even with shipping and wrapping');
$cart->items[99]=15;$q=$module->quote($cart);
check($q!==null && abs($q['total_before']-27)<0.000001 && abs($q['fee_incl']-4)<0.000001,'Exact minimum is eligible; full order total and fee retain shipping/wrapping');
$cart->items[99]=100;check($module->quote($cart)!==null,'Exact maximum remains eligible despite shipping/wrapping');
$cart->items[99]=100.01;check($module->quote($cart)===null && $module->hookPaymentOptions(array('cart'=>$cart))===array(),'Above maximum removes the real payment option');
$cart->items[99]=20;$cart->productDiscount=5;check($module->quote($cart)!==null,'Discounted product total exactly at minimum is eligible');
$cart->productDiscount=5.01;check($module->quote($cart)===null,'Discounted products below minimum remain hidden');
$cart->productDiscount=0;$cart->items=array(99=>10,88=>20);$before=$cart->items;
check($module->quote($cart)===null && $cart->items===$before,'Pending COD service does not raise eligibility and quote does not mutate cart');
$cart->items=array(99=>10,188=>50);check($module->quote($cart)===null,'Copied foreign-shop COD service reference cannot raise eligibility');
$cart->items=array(88=>20);check($module->quote($cart)===null,'A fee-only cart has no eligible merchandise');
$cart->items=array(99=>14.999999);check($module->quote($cart)!==null,'Native currency rounding matches a displayed 15 EUR total');
$cart->items[99]=100.005;check($module->quote($cart)===null,'Rounded total above maximum stays hidden');
$cart->items[99]=100.004;check($module->quote($cart)!==null,'Rounded total equal to maximum is eligible');
$cart->id_currency=3;$cart->shipping=250;$cart->wrapping=125;$cart->items[99]=375;
check($module->quote($cart)!==null,'375 CZK is eligible at a 15 EUR base-currency minimum');
$cart->items[99]=374.75;check($module->quote($cart)===null,'14.99 EUR converted product total is below minimum');
$cart->items[99]=2500;check($module->quote($cart)!==null,'Converted exact maximum excludes shipping from the bound');
$cart->items[99]=2500.25;check($module->quote($cart)===null,'Converted amount above maximum is hidden');
list($controller,$module,$cart)=limitFixture(0,0);$cart->items[99]=10000;$cart->shipping=500;
check($module->quote($cart)!==null,'Zero maximum remains unlimited');
list($controller,$module,$cart)=limitFixture();$rules=JooimCodShopSettings::read('JOOIM_COD_RULES',1);$rules[0]['type']='percent';$rules[0]['fee']=10;JooimCodShopSettings::write('JOOIM_COD_RULES',$rules,1);
$cart->items[99]=15;$cart->shipping=5;near($module->quote($cart)['fee_incl'],2,'Existing percentage fee still uses the full checkout total');
$rules[0]['free_from']=50;JooimCodShopSettings::write('JOOIM_COD_RULES',$rules,1);$cart->items[99]=45;$cart->shipping=5;
near($module->quote($cart)['fee_incl'],0,'Existing free-fee threshold retains full checkout total basis');
list($controller,$module,$cart)=limitFixture();
$cart->items[99]=10;$cart->shipping=20;
check(checkoutRedirect($controller)==='order' && $module->validationCalls===0 && !Order::$ordered && !isset($cart->items[88]),'Direct confirmation cannot bypass the minimum');
list($controller,$module,$cart)=limitFixture();$cart->items[99]=101;
check(checkoutRedirect($controller)==='order' && $module->validationCalls===0 && !Order::$ordered,'Direct confirmation cannot bypass the maximum');
list($controller,$module,$cart)=limitFixture();$rules=JooimCodShopSettings::read('JOOIM_COD_RULES',1);$rules[0]['minimum']=35;JooimCodShopSettings::write('JOOIM_COD_RULES',$rules,1);
check(checkoutRedirect($controller)==='order' && $module->validationCalls===0,'Changed BO minimum invalidates an already displayed confirmation');
// Different shop rules and default currency remain isolated.
list($controller,$module,$cart)=limitFixture();$rulesB=JooimCodShopSettings::read('JOOIM_COD_RULES',1);$rulesB[0]['minimum']=40;$rulesB[0]['fee']=0;
JooimCodShopSettings::write('JOOIM_COD_RULES',$rulesB,2);$cart->items[99]=30;$cart->shipping=50;
check($module->quote($cart)!==null,'Shop A uses its own minimum');$module->context->shop=new Shop(2);$cart->id_shop=2;
check($module->quote($cart)===null,'Shop B applies its distinct minimum to the same merchandise total');
echo 'PASS: '.($count-$initialCount).' COD product-only amount-limit checks (no live PrestaShop/MySQL).'.PHP_EOL;
