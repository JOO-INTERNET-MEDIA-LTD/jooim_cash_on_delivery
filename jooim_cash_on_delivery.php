<?php
if (!defined('_PS_VERSION_')) {
    exit;
}
require_once __DIR__.'/classes/FeeCalculator.php';
require_once __DIR__.'/classes/JooboxMarketing.php';

class Jooim_cash_on_delivery extends PaymentModule
{
    use JooimCodJooboxMarketing;
    const RULES = 'JOOIM_COD_RULES';
    const PRODUCTS = 'JOOIM_COD_PRODUCTS';
    private $cleaning = false;
    private $addingFee = false;

    public function __construct()
    {
        $this->name = 'jooim_cash_on_delivery';
        $this->tab = 'payments_gateways';
        $this->version = '1.0.0';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->bootstrap = true;
        $this->controllers = array('payment');
        $this->ps_versions_compliancy = array('min' => '8.0.0', 'max' => '9.99.99');
        parent::__construct();
        $this->displayName = $this->l('Cash on delivery');
        $this->description = $this->l('Cash on delivery with a fee preserved during order edits.');
    }

    public function install()
    {
        return parent::install() && $this->registerHook(array('paymentOptions', 'displayPaymentReturn', 'displayFooter', 'actionFrontControllerInitAfter', 'actionCartUpdateQuantityBefore'));
    }

    public function uninstall()
    {
        // Retain fee products and cart prices referenced by historical orders.
        return parent::uninstall();
    }

    public function rules()
    {
        $rules = json_decode((string) Configuration::get(self::RULES), true);
        return is_array($rules) ? $rules : array();
    }

    public function productMap()
    {
        $products = json_decode((string) Configuration::get(self::PRODUCTS), true);
        return is_array($products) ? $products : array();
    }

    public function hookActionFrontControllerInitAfter($params)
    {
        $controller = $this->context->controller;
        if ($this->cleaning || !$this->context->cart || !$this->context->cart->id
            || ($controller instanceof ModuleFrontController && isset($controller->module)
                && $controller->module->name === $this->name)) {
            return;
        }
        $db = Db::getInstance();
        $lock = $this->lockName($this->context->cart);
        if ((int) $db->getValue("SELECT GET_LOCK('".pSQL($lock)."', 0)") !== 1) {
            throw new PrestaShopException($this->l('Checkout is being updated. Please try again.'));
        }
        // Keep the same lock through other payment controllers' postProcess, not just cleanup.
        // PHP also releases this on fatal errors/shutdown, and MySQL on connection close.
        register_shutdown_function(function () use ($db, $lock) {
            $db->getValue("SELECT RELEASE_LOCK('".pSQL($lock)."')");
        });
        $this->removePendingFee($this->context->cart, true);
    }

    public function hookActionCartUpdateQuantityBefore($params)
    {
        if (!$this->addingFee && !defined('_PS_ADMIN_DIR_') && isset($params['product'])
            && in_array((int) $params['product']->id, array_map('intval', $this->productMap()), true)) {
            // Core checks this object immediately after this hook, before inserting cart_product.
            $params['product']->available_for_order = false;
        }
    }

    public function lockName(Cart $cart)
    {
        return substr('jooim_cod_'.hash('sha256', _DB_NAME_._DB_PREFIX_.(int) $cart->id), 0, 64);
    }

    public function removePendingFee(Cart $cart, $alreadyLocked = false)
    {
        if (!$cart->id) {
            return true;
        }
        $db = Db::getInstance();
        $lock = $this->lockName($cart);
        if (!$alreadyLocked && (int) $db->getValue("SELECT GET_LOCK('".pSQL($lock)."', 0)") !== 1) {
            return false;
        }
        $this->cleaning = true;
        try {
            if (Order::getIdByCartId((int) $cart->id)) {
                return true;
            }
            foreach ($this->productMap() as $id) {
                $cart->deleteProduct((int) $id, 0);
                SpecificPrice::deleteByIdCart((int) $cart->id, (int) $id, 0);
            }
            SpecificPrice::flushCache();
            Cart::resetStaticCache();
            return true;
        } finally {
            $this->cleaning = false;
            if (!$alreadyLocked) {
                $db->getValue("SELECT RELEASE_LOCK('".pSQL($lock)."')");
            }
        }
    }

    public function eligible(Cart $cart)
    {
        if (!$this->active || !$cart->id || !$cart->id_customer || !$cart->id_address_delivery
            || !$cart->id_address_invoice || $cart->isVirtualCart() || Order::getIdByCartId((int) $cart->id)
            || (int) $cart->id_shop !== (int) $this->context->shop->id || $cart->getCartRules()
            || !Customer::customerHasAddress((int) $cart->id_customer, (int) $cart->id_address_delivery)
            || !Customer::customerHasAddress((int) $cart->id_customer, (int) $cart->id_address_invoice)) {
            return false;
        }
        $allowed = false;
        foreach (Module::getPaymentModules() as $module) {
            if ($module['name'] === $this->name) {
                $allowed = true;
            }
        }
        $packages = $cart->getPackageList();
        $count = 0;
        foreach ($packages as $list) {
            $count += count($list);
        }
        return $allowed && $count === 1;
    }

    public function quote(Cart $cart)
    {
        if (!$this->eligible($cart)) {
            return null;
        }
        $carrier = new Carrier((int) $cart->id_carrier);
        $currency = new Currency((int) $cart->id_currency);
        if (!Validate::isLoadedObject($carrier) || !$carrier->active || $carrier->deleted || !Validate::isLoadedObject($currency)
            || (float) $currency->conversion_rate <= 0) {
            return null;
        }
        $baseCurrency = new Currency((int) Configuration::get('PS_CURRENCY_DEFAULT'));
        if (!Validate::isLoadedObject($baseCurrency) || (float) $baseCurrency->conversion_rate <= 0) {
            return null;
        }
        $total = (float) $cart->getOrderTotal(true, Cart::BOTH);
        $baseTotal = Tools::convertPriceFull($total, $currency, $baseCurrency);
        $rule = JooimCodFeeCalculator::select($this->rules(), $carrier->id_reference,
            Address::getZoneById((int) $cart->id_address_delivery), $currency->id, $baseTotal);
        if (!$rule) {
            return null;
        }
        $map = $this->productMap();
        if ($rule['calculated_fee'] > 0) {
            $productId = isset($map[$rule['tax_group']]) ? (int) $map[$rule['tax_group']] : 0;
            $product = new Product($productId);
            if (!Validate::isLoadedObject($product) || !$product->active || !$product->is_virtual
                || (int) $product->id_tax_rules_group !== (int) $rule['tax_group']) {
                return null;
            }
            $groupId = Customer::getDefaultGroupId((int) $cart->id_customer);
            $categoryReduction = GroupReduction::getValueForProduct($productId, $groupId);
            if (($categoryReduction !== false && (float) $categoryReduction > 0)
                || ($categoryReduction === false && (float) Group::getReductionByIdGroup($groupId) > 0)) {
                return null;
            }
        }
        $state = new OrderState((int) $rule['state']);
        if (!Validate::isLoadedObject($state) || $state->deleted || $state->paid) {
            return null;
        }
        $addressId = Configuration::get('PS_TAX_ADDRESS_TYPE') === 'id_address_invoice'
            ? $cart->id_address_invoice : $cart->id_address_delivery;
        $calculator = TaxManagerFactory::getManager(new Address((int) $addressId), (int) $rule['tax_group'])->getTaxCalculator();
        $input = Tools::convertPriceFull($rule['calculated_fee'], $baseCurrency, $currency);
        $taxEnabled = !Tax::excludeTaxeOption();
        $rule['fee_excl'] = $rule['tax_included'] && $taxEnabled ? $calculator->removeTaxes($input) : $input;
        $rule['fee_incl'] = $taxEnabled ? $calculator->addTaxes($rule['fee_excl']) : $rule['fee_excl'];
        $rule['total_before'] = $total;
        return $rule;
    }

    public function hookPaymentOptions($params)
    {
        $quote = $this->quote($params['cart']);
        if (!$quote) {
            return array();
        }
        $fee = $this->context->getCurrentLocale()->formatPrice($quote['fee_incl'], $this->context->currency->iso_code);
        $option = new PrestaShop\PrestaShop\Core\Payment\PaymentOption();
        $option->setModuleName($this->name)->setCallToActionText($this->l('Cash on delivery').' (+'.$fee.')')
            ->setAction($this->context->link->getModuleLink($this->name, 'payment', array(), true));
        return array($option);
    }

    public function prepareFee(Cart $cart, array $quote)
    {
        if ($quote['fee_excl'] <= 0) {
            return;
        }
        $map = $this->productMap();
        $key = (string) $quote['tax_group'];
        if (empty($map[$key]) || !Validate::isLoadedObject(new Product((int) $map[$key]))) {
            throw new RuntimeException('Fee product unavailable.');
        }
        $id = (int) $map[$key];
        // Core group reductions also apply to service products. Fail rather than charge a different fee.
        $groupId = Customer::getDefaultGroupId((int) $cart->id_customer);
        $categoryReduction = GroupReduction::getValueForProduct($id, $groupId);
        if (($categoryReduction !== false && (float) $categoryReduction > 0)
            || ($categoryReduction === false && (float) Group::getReductionByIdGroup($groupId) > 0)) {
            throw new RuntimeException('Group discounts on fee products are not supported.');
        }
        $price = new SpecificPrice();
        $price->id_product = $id;
        $price->id_shop = (int) $cart->id_shop;
        $price->id_shop_group = 0;
        $price->id_cart = (int) $cart->id;
        $price->id_currency = (int) $cart->id_currency;
        $price->id_country = 0;
        $price->id_group = 0;
        $price->id_customer = (int) $cart->id_customer;
        $price->id_product_attribute = 0;
        $price->price = $quote['fee_excl'];
        $price->from_quantity = 1;
        $price->reduction = 0;
        $price->reduction_tax = 0;
        $price->reduction_type = 'amount';
        $price->from = '0000-00-00 00:00:00';
        $price->to = '0000-00-00 00:00:00';
        if (!$price->add()) {
            throw new RuntimeException('Fee price could not be saved.');
        }
        SpecificPrice::flushCache();
        $this->addingFee = true;
        try {
            if ($cart->updateQty(1, $id, 0, false, 'up', (int) $cart->id_address_delivery) !== true) {
                throw new RuntimeException('Fee item could not be added.');
            }
        } finally {
            $this->addingFee = false;
        }
        Cart::resetStaticCache();
    }

    private function ensureFeeProduct($taxGroup)
    {
        $map = $this->productMap();
        if (!empty($map[$taxGroup]) && Validate::isLoadedObject(new Product((int) $map[$taxGroup]))) {
            return;
        }
        $product = new Product();
        $product->id_shop_default = (int) $this->context->shop->id;
        $product->id_category_default = (int) Configuration::get('PS_HOME_CATEGORY');
        $product->price = 0;
        $product->id_tax_rules_group = (int) $taxGroup;
        $product->active = 1;
        $product->visibility = 'none';
        $product->available_for_order = 1;
        $product->show_price = 1;
        $product->is_virtual = 1;
        $product->reference = 'JOOIM-COD-SERVICE';
        $product->out_of_stock = 1;
        foreach (Language::getLanguages(false) as $language) {
            $product->name[(int) $language['id_lang']] = $this->l('Cash on delivery fee');
            $product->link_rewrite[(int) $language['id_lang']] = 'cash-on-delivery-fee';
        }
        if (!$product->add() || !$product->addToCategories(array($product->id_category_default))) {
            throw new RuntimeException('Could not create fee product.');
        }
        StockAvailable::setProductOutOfStock((int) $product->id, 1, (int) $this->context->shop->id);
        // A service must not form an out-of-stock package when split-shipping is enabled.
        StockAvailable::setQuantity((int) $product->id, 0, 1000000000, (int) $this->context->shop->id);
        $map[$taxGroup] = (int) $product->id;
        if (!Configuration::updateValue(self::PRODUCTS, json_encode($map))) {
            throw new RuntimeException('Could not save fee product.');
        }
    }

    public function getContent()
    {
        if (Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayError($this->l('Select one shop before configuring this module.'));
        }
        $output = '';
        if (Tools::isSubmit('saveJooimCod') || Tools::isSubmit('deleteJooimCod')) {
            if (!hash_equals(Tools::getAdminTokenLite('AdminModules'), (string) Tools::getValue('token'))) {
                return $this->displayError($this->l('Invalid request.'));
            }
            try {
                $rules = $this->rules();
                $index = filter_var(Tools::getValue('rule_id', -1), FILTER_VALIDATE_INT);
                if ($index === false || $index < -1 || ($index >= 0 && !isset($rules[$index]))) {
                    throw new InvalidArgumentException('Invalid rule.');
                }
                if (Tools::isSubmit('deleteJooimCod')) {
                    if ($index < 0) {
                        throw new InvalidArgumentException('Select a rule.');
                    }
                    unset($rules[$index]);
                    $rules = array_values($rules);
                } else {
                    $rule = $this->readRule();
                    $this->ensureFeeProduct($rule['tax_group']);
                    if ($index < 0) {
                        $rules[] = $rule;
                    } else {
                        $rules[$index] = $rule;
                    }
                }
                if (!Configuration::updateValue(self::RULES, json_encode($rules))) {
                    throw new RuntimeException('Could not save rules.');
                }
                $output .= $this->displayConfirmation($this->l('Settings updated.'));
            } catch (Exception $e) {
                $output .= $this->displayError(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            }
        }
        return $output.$this->renderRules().$this->renderJooboxSupportPanel().$this->renderUpdateCheckPanel();
    }

    private function readRule()
    {
        $rule = array();
        foreach (array('fee', 'minimum', 'maximum', 'free_from') as $field) {
            $raw = str_replace(',', '.', (string) Tools::getValue($field));
            if (!is_numeric($raw) || !is_finite((float) $raw) || (float) $raw < 0 || (float) $raw > 100000000) {
                throw new InvalidArgumentException('Invalid amount: '.$field);
            }
            $rule[$field] = (float) $raw;
        }
        $rule['type'] = (string) Tools::getValue('type');
        if (!in_array($rule['type'], array('fixed', 'percent'), true)
            || ($rule['type'] === 'percent' && $rule['fee'] > 100)
            || ($rule['maximum'] > 0 && $rule['maximum'] < $rule['minimum'])) {
            throw new InvalidArgumentException('Invalid fee type or range.');
        }
        $carrier = new Carrier((int) Tools::getValue('carrier'));
        $zone = new Zone((int) Tools::getValue('zone'));
        $state = new OrderState((int) Tools::getValue('state'));
        $taxGroup = (int) Tools::getValue('tax_group');
        if (!Validate::isLoadedObject($carrier) || $carrier->deleted || !Validate::isLoadedObject($zone)
            || !Validate::isLoadedObject($state) || $state->deleted || $state->paid
            || ($taxGroup !== 0 && !Validate::isLoadedObject(new TaxRulesGroup($taxGroup)))) {
            throw new InvalidArgumentException('Invalid carrier, zone, unpaid order state or tax group.');
        }
        $rule['carrier'] = (int) $carrier->id_reference;
        $rule['zone'] = (int) $zone->id;
        $rule['state'] = (int) $state->id;
        $rule['tax_group'] = $taxGroup;
        $rule['currencies'] = array_values(array_unique(array_map('intval', (array) Tools::getValue('currencies', array()))));
        if (!$rule['currencies']) {
            throw new InvalidArgumentException('Select at least one currency.');
        }
        foreach ($rule['currencies'] as $id) {
            $currency = new Currency($id);
            if (!Validate::isLoadedObject($currency) || !$currency->active || $currency->deleted) {
                throw new InvalidArgumentException('Invalid currency.');
            }
        }
        $rule['active'] = (int) (Tools::getValue('active') === '1');
        $rule['tax_included'] = (int) (Tools::getValue('tax_included') === '1');
        return $rule;
    }

    private function selectInput($name, $label, array $options, $value, $multiple = false)
    {
        $html = '<label>'.$label.'</label><select class="form-control" name="'.$name.($multiple ? '[]' : '').'"'.($multiple ? ' multiple' : '').'>';
        foreach ($options as $id => $text) {
            $selected = $multiple ? in_array((int) $id, (array) $value, true) : (string) $id === (string) $value;
            $html .= '<option value="'.htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8').'"'.($selected ? ' selected' : '').'>'.htmlspecialchars($text, ENT_QUOTES, 'UTF-8').'</option>';
        }
        return $html.'</select>';
    }

    private function renderRules()
    {
        $rules = $this->rules();
        $index = (int) Tools::getValue('edit_rule', -1);
        $rule = isset($rules[$index]) ? $rules[$index] : array('carrier' => 0, 'zone' => 0, 'type' => 'fixed', 'fee' => 0,
            'minimum' => 0, 'maximum' => 0, 'free_from' => 0, 'currencies' => array(), 'active' => 0,
            'tax_included' => 1, 'tax_group' => 0, 'state' => Configuration::get('PS_OS_COD_VALIDATION'));
        $url = AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules');
        $html = '<div class="panel"><h3>'.$this->l('Cash on delivery rules').'</h3><p>'.$this->l('First matching rule wins. Amounts use the shop default currency; the base includes tax and shipping. Cart discounts and split shipments are not supported.').'</p>';
        $carrierOptions = array();
        $selectedCarrier = 0;
        foreach (Carrier::getCarriers((int) $this->context->language->id, false, false, false, null, Carrier::ALL_CARRIERS) as $carrier) {
            $carrierOptions[$carrier['id_carrier']] = $carrier['name'].' (#'.$carrier['id_carrier'].')';
            if ((int) $carrier['id_reference'] === (int) $rule['carrier']) {
                $selectedCarrier = (int) $carrier['id_carrier'];
            }
        }
        $zones = array();
        foreach (Zone::getZones() as $zone) { $zones[$zone['id_zone']] = $zone['name']; }
        $currencies = array();
        foreach (Currency::getCurrencies(false, true) as $currency) { $currencies[$currency['id_currency']] = $currency['iso_code']; }
        $states = array();
        foreach (OrderState::getOrderStates((int) $this->context->language->id) as $state) {
            if (!$state['paid']) { $states[$state['id_order_state']] = $state['name']; }
        }
        $taxGroups = array(0 => $this->l('No tax'));
        foreach (TaxRulesGroup::getTaxRulesGroups() as $group) { $taxGroups[$group['id_tax_rules_group']] = $group['name']; }
        foreach ($rules as $id => $item) {
            $html .= '<p>#'.($id + 1).' — '.$item['type'].' '.htmlspecialchars((string) $item['fee'], ENT_QUOTES, 'UTF-8').' · '.$this->l('Carrier reference').': '.(int) $item['carrier'].' · '.$this->l('Zone').': '.(int) $item['zone'].' · '.($item['active'] ? $this->l('Active') : $this->l('Inactive')).' <a href="'.htmlspecialchars($url.'&edit_rule='.$id, ENT_QUOTES, 'UTF-8').'">'.$this->l('Edit').'</a></p>';
        }
        $html .= '<p><a href="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'">'.$this->l('Add new rule').'</a></p><form method="post" action="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'"><input type="hidden" name="rule_id" value="'.(isset($rules[$index]) ? $index : -1).'">';
        $html .= $this->selectInput('carrier', $this->l('Carrier'), $carrierOptions, $selectedCarrier);
        $html .= $this->selectInput('zone', $this->l('Carrier zone'), $zones, $rule['zone']);
        $html .= $this->selectInput('type', $this->l('Fee type'), array('fixed' => $this->l('Fixed amount'), 'percent' => $this->l('Percentage')), $rule['type']);
        foreach (array('fee' => $this->l('Fee'), 'minimum' => $this->l('Offer from'), 'maximum' => $this->l('Offer up to (0 = unlimited)'), 'free_from' => $this->l('Free from (0 = disabled)')) as $name => $label) {
            $html .= '<label>'.$label.'</label><input class="form-control" name="'.$name.'" type="number" min="0" step="0.000001" required value="'.htmlspecialchars((string) $rule[$name], ENT_QUOTES, 'UTF-8').'">';
        }
        $html .= $this->selectInput('currencies', $this->l('Allowed currencies'), $currencies, $rule['currencies'], true);
        $html .= $this->selectInput('active', $this->l('Active'), array(0 => $this->l('No'), 1 => $this->l('Yes')), $rule['active']);
        $html .= $this->selectInput('tax_included', $this->l('Entered fee includes tax'), array(0 => $this->l('No'), 1 => $this->l('Yes')), $rule['tax_included']);
        $html .= $this->selectInput('tax_group', $this->l('Fee tax rules group'), $taxGroups, $rule['tax_group']);
        $html .= $this->selectInput('state', $this->l('Initial unpaid order state'), $states, $rule['state']);
        $html .= '<p><button class="btn btn-primary" name="saveJooimCod" value="1">'.$this->l('Save').'</button> <button class="btn btn-danger" name="deleteJooimCod" value="1">'.$this->l('Delete selected rule').'</button></p></form></div>';
        return $html;
    }

    public function hookDisplayPaymentReturn($params)
    {
        if (empty($params['order']) || $params['order']->module !== $this->name) { return ''; }
        return '<p>'.htmlspecialchars($this->l('Pay the order total to the carrier on delivery.'), ENT_QUOTES, 'UTF-8').'</p>';
    }

    public function hookDisplayFooter($params)
    {
        $this->context->smarty->assign('joobox_home_url', 'https://joobox.eu');
        return $this->display(__FILE__, 'views/templates/hook/footer_attribution.tpl');
    }
}
