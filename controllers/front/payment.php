<?php
if (!defined('_PS_VERSION_')) { exit; }

/** @property Jooim_cash_on_delivery $module */
class Jooim_cash_on_deliveryPaymentModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    // Core auth=true rejects guest checkout before our cart-owner checks run.
    public $auth = false;

    private function signature(array $quote)
    {
        return $this->module->checkoutSignature($this->context->cart, $quote);
    }

    public function postProcess()
    {
        $cart = $this->context->cart;
        $customer = $this->context->customer;
        if (!Validate::isLoadedObject($customer) || (int) $customer->id !== (int) $cart->id_customer
            || !hash_equals((string) $customer->secure_key, (string) $cart->secure_key)) {
            $this->fail();
        }
        if (Tools::isSubmit('confirm_cod')) {
            $csrf = Tools::getValue('cod_token');
            if ($_SERVER['REQUEST_METHOD'] !== 'POST'
                || !is_string($csrf) || !hash_equals(Tools::getToken(false), $csrf)) {
                $this->fail();
            }
            $db = Db::getInstance();
            $lock = $this->module->lockName($cart);
            if ((int) $db->getValue("SELECT GET_LOCK('".pSQL($lock)."', 0)") !== 1) {
                $this->fail();
            }
            $success = false;
            $stage = 'payment_initial_quote';
            try {
                if (Order::getIdByCartId((int) $cart->id)) {
                    throw new RuntimeException('Order already exists.');
                }
                $this->module->removePendingFee($cart, true);
                $vat = null;
                $approvedSubtotal = null;
                if (array_key_exists('jooim_vat_quote', $_POST)) {
                    $stage = 'payment_vat_quote';
                    $vat = Module::isEnabled('jooim_vat_manager') ? Module::getInstanceByName('jooim_vat_manager') : null;
                    if (!$vat || !is_callable([$vat, 'jooimVatApprovedAmount']) || !is_callable([$vat, 'jooimVatFinalizeCod'])) {
                        throw new RuntimeException('VAT quote handler unavailable.');
                    }
                    $approvedSubtotal = $vat->jooimVatApprovedAmount($cart, $this->module->name);
                    if ($approvedSubtotal === null) {
                        throw new RuntimeException('VAT quote was not approved.');
                    }
                }
                $quote = $this->module->quote($cart);
                $signature = Tools::getValue('quote_signature');
                if (!$quote || !is_string($signature) || !hash_equals($this->signature($quote), $signature)) {
                    throw new RuntimeException('Cart changed.');
                }
                // Pending service was removed before signing checks; validate ordinary goods only.
                $stage = 'payment_stock';
                if (!$cart->checkQuantities()) {
                    throw new RuntimeException('Products unavailable.');
                }
                $cleanQuote = $this->module->quote($cart);
                if (!$cleanQuote) { throw new RuntimeException('Cart changed.'); }
                $stage = 'confirmation_prepare_fee';
                $this->module->prepareFee($cart, $cleanQuote);
                $stage = 'payment_final_quote';
                $confirmedQuote = $this->module->quote($cart);
                if (!$confirmedQuote || $confirmedQuote['payable_total'] === null
                    || !hash_equals($this->signature($confirmedQuote), $signature)) {
                    throw new RuntimeException('Cart changed.');
                }
                $total = (float) $cart->getOrderTotal(true, Cart::BOTH);
                $precision = (int) $this->context->currency->precision;
                // Customer authorizes the signed goods total plus the disclosed nominal fee.
                // Native coupons may reduce the fee; never charge more than that authorization.
                $expected = Tools::ps_round($quote['total_before'] + $quote['fee_incl'], $precision);
                $actual = Tools::ps_round($total, $precision);
                $tolerance = pow(10, -$precision) / 2;
                if (!$this->module->eligible($cart) || $actual > $expected + $tolerance
                    || (!$quote['cart_rules'] && abs($actual - $expected) > $tolerance)) {
                    throw new RuntimeException('Cart total changed.');
                }
                if ($vat) {
                    $stage = 'payment_vat_final_amount';
                    if (!$vat->jooimVatFinalizeCod($cart, $approvedSubtotal, $total, (float) $quote['fee_incl'])) {
                        throw new RuntimeException('VAT order total was not approved.');
                    }
                }
                // Fee is already native cart data: core creates detail/taxes/invoice consistently.
                $this->module->validateOrder((int) $cart->id, (int) $quote['state'], $total,
                    $this->module->displayName, null, array(), (int) $cart->id_currency, false, $customer->secure_key);
                $success = (bool) Order::getIdByCartId((int) $cart->id);
            } catch (Throwable $e) {
                $this->recordFailure($stage, $e);
                // Do not log request data, tokens or customer secrets.
                $this->module->removePendingFee($cart, true);
            } finally {
                $db->getValue("SELECT RELEASE_LOCK('".pSQL($lock)."')");
            }
            if (!$success) { $this->fail(); }
            Tools::redirect($this->context->link->getPageLink('order-confirmation', true, null, array(
                'id_cart' => (int) $cart->id, 'id_module' => (int) $this->module->id,
                'id_order' => (int) $this->module->currentOrder, 'key' => $customer->secure_key)));
        }
    }

    private function recordFailure($stage, ?Throwable $error = null)
    {
        // Fixed technical codes only: never log exceptions, cart/customer data or tokens.
        try {
            $message = 'jooim_cash_on_delivery: '.$stage.'; quote='.$this->module->quoteFailureCode();
            if ($stage === 'confirmation_prepare_fee') {
                $message .= '; fee='.$this->module->feeFailureCode();
                if ($error !== null) { $message .= '; error='.get_class($error); }
            }
            PrestaShopLogger::addLog($message, 3);
        } catch (Throwable $ignored) { /* Diagnostics must not interrupt safe checkout cleanup. */ }
    }

    private function fail()
    {
        Tools::redirect($this->context->link->getPageLink('order', true, null, array('step' => 3)));
        exit;
    }

    public function initContent()
    {
        // This is a POST-only payment action, never a second confirmation page.
        $this->fail();
    }
}
