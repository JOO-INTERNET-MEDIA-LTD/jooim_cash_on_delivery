<?php
if (!defined('_PS_VERSION_')) { exit; }

/** @property Jooim_cash_on_delivery $module */
class Jooim_cash_on_deliveryPaymentModuleFrontController extends ModuleFrontController
{
    public $ssl = true;
    public $auth = true;
    public $guestAllowed = true;

    private function signature(array $quote)
    {
        $cart = $this->context->cart;
        return hash_hmac('sha256', json_encode(array($cart->id, $cart->id_shop, $cart->id_customer, $cart->id_currency,
            $cart->id_address_delivery, $cart->id_address_invoice, $cart->id_carrier,
            JooimCodCheckoutSnapshot::lines($cart->getProducts(true)), $quote)), _COOKIE_KEY_);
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
            try {
                if (Order::getIdByCartId((int) $cart->id)) {
                    throw new RuntimeException('Order already exists.');
                }
                $this->module->removePendingFee($cart, true);
                $quote = $this->module->quote($cart);
                $signature = Tools::getValue('quote_signature');
                if (!$quote || !is_string($signature) || !hash_equals($this->signature($quote), $signature)) {
                    throw new RuntimeException('Cart changed.');
                }
                if (!$cart->checkQuantities()) {
                    throw new RuntimeException('Products unavailable.');
                }
                $this->module->prepareFee($cart, $quote);
                $total = (float) $cart->getOrderTotal(true, Cart::BOTH);
                $precision = (int) $this->context->currency->precision;
                $expected = Tools::ps_round($quote['total_before'] + $quote['fee_incl'], $precision);
                if (!$this->module->eligible($cart) || abs(Tools::ps_round($total, $precision) - $expected) > pow(10, -$precision) / 2) {
                    throw new RuntimeException('Cart total changed.');
                }
                // Fee is already native cart data: core creates detail/taxes/invoice consistently.
                $this->module->validateOrder((int) $cart->id, (int) $quote['state'], $total,
                    $this->module->displayName, null, array(), (int) $cart->id_currency, false, $customer->secure_key);
                $success = (bool) Order::getIdByCartId((int) $cart->id);
            } catch (Throwable $e) {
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

    private function fail()
    {
        Tools::redirect($this->context->link->getPageLink('order', true, null, array('step' => 3)));
        exit;
    }

    public function initContent()
    {
        parent::initContent();
        $cart = $this->context->cart;
        if (!$this->module->removePendingFee($cart)) { $this->fail(); }
        $quote = $this->module->quote($cart);
        if (!$quote) { $this->fail(); }
        $locale = $this->context->getCurrentLocale();
        $iso = $this->context->currency->iso_code;
        $this->context->smarty->assign(array(
            'cod_fee' => $locale->formatPrice($quote['fee_incl'], $iso),
            'cod_total' => $locale->formatPrice($quote['total_before'] + $quote['fee_incl'], $iso),
            'cod_action' => $this->context->link->getModuleLink($this->module->name, 'payment', array(), true),
            'cod_back' => $this->context->link->getPageLink('order', true),
            'cod_token' => Tools::getToken(false),
            'quote_signature' => $this->signature($quote),
        ));
        $this->setTemplate('module:jooim_cash_on_delivery/views/templates/front/payment.tpl');
    }
}
