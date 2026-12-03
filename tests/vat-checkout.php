<?php

require __DIR__ . '/checkout.php';

final class CodVatFixture
{
    public bool $acceptBase = true;
    public bool $acceptFinal = true;
    public array $amounts = [];

    public function jooimVatApprovedAmount(Cart $cart, string $payment): ?string
    {
        return $this->acceptBase && $payment === 'jooim_cash_on_delivery' ? '30.00' : null;
    }

    public function jooimVatFinalizeCod(Cart $cart, string $approved, float $total, float $fee): bool
    {
        $this->amounts[] = [$approved, $total, $fee];
        return $this->acceptFinal;
    }
}

$initialCount = $count;
foreach (['valid', 'vat_disabled', 'missing_approval', 'final_amount_denied'] as $scenario) {
    $_POST = ['jooim_vat_quote' => 'fixture-only'];
    [$controller, $module, $cart] = checkoutFixture();
    $vat = new CodVatFixture();
    $vat->acceptBase = $scenario !== 'missing_approval';
    $vat->acceptFinal = $scenario !== 'final_amount_denied';
    Module::$vatFixture = $scenario === 'vat_disabled' ? null : $vat;
    $expectedRedirect = $scenario === 'valid' ? 'order-confirmation' : 'order';
    check(checkoutRedirect($controller) === $expectedRedirect, 'VAT-integrated COD result for ' . $scenario);
    if ($scenario === 'valid') {
        check($module->validationCalls === 1 && $module->validatedTotal === 34.0 && isset($cart->items[88])
            && $vat->amounts === [['30.00', 34.0, 4.0]], 'Actual order uses the recorded exempt amount including the disclosed fee');
    } else {
        check($module->validationCalls === 0 && !isset($cart->items[88]) && empty(SpecificPrice::$prices[$cart->id]),
            'A failed VAT authorization stops the order and cleans the fee for ' . $scenario);
    }
}
$_POST = [];
Module::$vatFixture = null;
[$controller, $module, $cart] = checkoutFixture();
check($module->jooimVatCheckoutController(2) === 'payment' && $module->jooimVatCheckoutController(1) === null && $module->supportsJooimVatCheckout($cart)
    && $module->jooimVatCodQuoteAvailable($cart), 'COD declares the real payment entry and an available rule');
$cart->items[99] = 10.0;
check($module->supportsJooimVatCheckout($cart) && !$module->jooimVatCodQuoteAvailable($cart),
    'Amount restrictions are evaluated on the current merchandise total');

echo 'PASS: ' . ($count - $initialCount) . ' VAT checkout integration checks.' . PHP_EOL;
