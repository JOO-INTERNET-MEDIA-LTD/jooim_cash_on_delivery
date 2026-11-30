<?php
require __DIR__.'/checkout.php';
$initialCount=$count;
list($controller,$module,$cart)=checkoutFixture();
PrestaShopLogger::$logs=array();$cart->quantitiesAvailable=false;
check(checkoutRedirect($controller)==='order'&&$module->validationCalls===0,'Diagnostics preserve stock rejection');
check(PrestaShopLogger::$logs===array(array('jooim_cash_on_delivery: payment_stock; quote=none',3)),'Logs contain only fixed stage/quote codes');
check(!isset($cart->items[88]),'Diagnostic rejection still removes pending service');
list($controller,$module,$cart)=checkoutFixture();PrestaShopLogger::$logs=array();
$cart->items[99]=1;
check(checkoutRedirect($controller)==='order','Minimum safely redirects');
check(PrestaShopLogger::$logs===array(array('jooim_cash_on_delivery: payment_initial_quote; quote=matching_rule',3)),'Quote rule failure identified without cart values');
list($controller,$module,$cart)=checkoutFixture();PrestaShopLogger::$fail=true;$cart->quantitiesAvailable=false;
check(checkoutRedirect($controller)==='order'&&!isset($cart->items[88])&&$module->validationCalls===0,'Unavailable logger preserves failure cleanup and rejection');
PrestaShopLogger::$fail=false;
echo 'PASS: '.($count-$initialCount).' checkout diagnostic/privacy/failure checks.'.PHP_EOL;
