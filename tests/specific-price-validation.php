<?php
/** Native PS8.2/9.0 price-validator contract at actual prepareFee persistence boundary. */
require __DIR__.'/checkout.php';
$initialCount=$count;
check(!Validate::isNegativePrice(4/1.23),'Unformatted tax-exclusive recurring decimal reproduces native validation rejection');
foreach(array(4/1.23,5/1.2,0.000001,0.00000009,12.3456789,12345678.123456) as $amount) {
    list($controller,$module,$cart)=checkoutFixture();$module->removePendingFee($cart);
    $quote=$module->quote($cart);$quote['fee_excl']=$amount;
    $module->prepareFee($cart,$quote);
    $stored=SpecificPrice::$prices[$cart->id][88];
    check(is_string($stored)&&preg_match('/^[0-9]+\.[0-9]{6}$/',$stored)===1,'Price serialized as fixed six-decimal text');
    check(Validate::isNegativePrice($stored)===1,'Prepared price passes exact native validator');
    near((float)$stored,Tools::ps_round($amount,6),'Stored amount matches six-decimal storage precision');
}
list($controller,$module,$cart,$context)=checkoutFixture();$module->removePendingFee($cart);Tax::$excluded=false;
$quote=$module->quote($cart);
check(!Validate::isNegativePrice($quote['fee_excl']),'Taxed native quote retains a recurring amount before persistence formatting');
refreshCheckoutInputs($controller,$context);
check(checkoutRedirect($controller)==='order-confirmation'&&$module->validationCalls===1&&Order::$ordered,'Single checkout POST completes with validated stored service price (synthetic tax/order storage)');
check(SpecificPrice::$prices[$cart->id][88]==='3.252033','Tax-inclusive four-euro fee stores a valid tax-exclusive unit price');
echo 'PASS: '.($count-$initialCount).' native price-validation/decimal serialization/checkout regression checks.'.PHP_EOL;
