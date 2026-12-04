<?php
if (!defined('_PS_VERSION_')) {
    exit;
}
require_once __DIR__.'/classes/FeeCalculator.php';
require_once __DIR__.'/classes/JooboxMarketing.php';
require_once __DIR__.'/classes/ShopSettings.php';
require_once __DIR__.'/classes/CheckoutSnapshot.php';
require_once __DIR__.'/classes/OfferCart.php';
require_once __DIR__.'/classes/FeeStock.php';
require_once __DIR__.'/classes/CodOrderState.php';
require_once __DIR__.'/classes/LanguageCatalog.php';

class Jooim_cash_on_delivery extends PaymentModule
{
    use JooimCodJooboxMarketing;
    const RULES = 'JOOIM_COD_RULES';
    const PRODUCTS = 'JOOIM_COD_PRODUCTS';
    const FEE_REFERENCE = 'JOOIM-COD-SERVICE';
    private $cleaning = false;
    private $addingFee = false;
    private $quoteFailure = 'none';
    private $feeFailure = 'none';

    public function __construct()
    {
        $this->name = 'jooim_cash_on_delivery';
        $this->tab = 'payments_gateways';
        $this->version = '1.00.01';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->bootstrap = true;
        $this->multistoreCompatibility = self::MULTISTORE_COMPATIBILITY_YES;
        $this->controllers = array('payment');
        $this->ps_versions_compliancy = array('min' => '8.0.0', 'max' => '9.99.99');
        parent::__construct();
        $this->displayName = $this->l('Cash on Delivery');
        $this->description = $this->l('Offer cash on delivery with configurable fees and order limits by carrier, delivery zone and currency.');
    }

    public function install()
    {
        return parent::install() && JooimCodOrderState::ensure() > 0 && $this->registerHook(array('paymentOptions', 'displayPaymentReturn', 'displayFooter', 'actionFrontControllerInitAfter', 'actionCartUpdateQuantityBefore'));
    }

    public function uninstall()
    {
        // Retain fee products and cart prices referenced by historical orders.
        return parent::uninstall();
    }

    public function rules($shopId = null)
    {
        return JooimCodShopSettings::read(self::RULES, $shopId === null ? $this->context->shop->id : $shopId);
    }

    public function productMap($shopId = null)
    {
        return JooimCodShopSettings::read(self::PRODUCTS, $shopId === null ? $this->context->shop->id : $shopId);
    }

    private function feeProduct($productId, $shopId, $taxGroup)
    {
        $product = new Product((int) $productId, false, null, (int) $shopId);
        if (!Validate::isLoadedObject($product) || (int) $product->id_shop_default !== (int) $shopId
            || !$product->isAssociatedToShop((int) $shopId) || !$product->active || !$product->is_virtual
            || $product->reference !== self::FEE_REFERENCE || (int) $product->id_tax_rules_group !== (int) $taxGroup) {
            return null;
        }
        return $product;
    }

    public function hookActionFrontControllerInitAfter($params)
    {
        $controller = $this->context->controller;
        if ($this->cleaning || !$this->context->cart || !$this->context->cart->id
            || ($controller instanceof ModuleFrontController && isset($controller->module)
                && $controller->module->name === $this->name)) {
            return;
        }
        if ((int) $this->context->cart->id_shop !== (int) $this->context->shop->id) {
            throw new PrestaShopException($this->l('Invalid request.'));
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
        if (isset($params['product']) && $params['product']->reference === self::FEE_REFERENCE) {
            // Core checks this object immediately after this hook, before inserting cart_product.
            $params['product']->available_for_order = $this->addingFee || defined('_PS_ADMIN_DIR_') || $this->isOwnedNativeReorder($params);
        }
    }

    private function isOwnedNativeReorder(array $params)
    {
        if (!($this->context->controller instanceof OrderController) || !Tools::isSubmit('submitReorder')
            || !isset($params['cart']) || !($params['cart'] instanceof Cart)
            || !Validate::isLoadedObject($this->context->customer)
            || (int) $params['cart']->id_customer !== (int) $this->context->customer->id
            || (int) $params['cart']->id_shop !== (int) $this->context->shop->id) {
            return false;
        }
        $sourceCartId = (int) Order::getCartIdStatic((int) Tools::getValue('id_order'), (int) $this->context->customer->id);
        return $sourceCartId > 0 && (int) $params['cart']->id !== $sourceCartId
            && (int) $params['cart']->id !== (int) $this->context->cart->id;
    }

    public function lockName(Cart $cart)
    {
        return substr('jooim_cod_'.hash('sha256', _DB_NAME_._DB_PREFIX_.(int) $cart->id), 0, 64);
    }

    public function removePendingFee(Cart $cart, $alreadyLocked = false)
    {
        if ((int) $cart->id_shop !== (int) $this->context->shop->id) {
            return false;
        }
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
            $ids = array_map('intval', $this->productMap((int) $cart->id_shop));
            // Reorders/shared-customer carts may contain a fee copied from another shop.
            foreach ($cart->getProducts(true) as $item) {
                if (isset($item['reference']) && $item['reference'] === self::FEE_REFERENCE) {
                    $ids[] = (int) $item['id_product'];
                }
            }
            foreach (array_unique($ids) as $id) {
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
            || (int) $cart->id_shop !== (int) $this->context->shop->id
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

    public function jooimVatCheckoutController(int $contractVersion): ?string
    {
        return $contractVersion === 2 ? 'payment' : null;
    }

    public function supportsJooimVatCheckout(Cart $cart): bool
    {
        return $this->eligible($cart);
    }

    public function jooimVatCodQuoteAvailable(Cart $cart): bool
    {
        return $this->quote($cart) !== null;
    }

    public function quoteFailureCode() { return $this->quoteFailure; }

    public function quote(Cart $cart)
    {
        $this->quoteFailure = 'eligibility';
        if (!$this->eligible($cart)) {
            return null;
        }
        $this->quoteFailure = 'carrier_currency';
        $carrier = new Carrier((int) $cart->id_carrier);
        $currency = new Currency((int) $cart->id_currency);
        if (!Validate::isLoadedObject($carrier) || !$carrier->active || $carrier->deleted
            || !$carrier->isAssociatedToShop((int) $cart->id_shop) || !Validate::isLoadedObject($currency)
            || !$currency->active || $currency->deleted || !$currency->isAssociatedToShop((int) $cart->id_shop)
            || (float) $currency->conversion_rate <= 0) {
            return null;
        }
        $this->quoteFailure = 'shop_currency';
        $shopId = (int) $cart->id_shop;
        $shop = new Shop($shopId);
        $baseCurrency = new Currency((int) Configuration::get('PS_CURRENCY_DEFAULT', null, (int) $shop->id_shop_group, $shopId));
        if (!Validate::isLoadedObject($baseCurrency) || (float) $baseCurrency->conversion_rate <= 0) {
            return null;
        }
        $this->quoteFailure = 'coupon_validity';
        $cartRules = $cart->getCartRules(CartRule::FILTER_ACTION_ALL, false);
        foreach ($cartRules as $cartRule) {
            if (!isset($cartRule['obj']) || !Validate::isLoadedObject($cartRule['obj'])
                || $cartRule['obj']->checkValidity($this->context, true, true)) { return null; }
        }
        $this->quoteFailure = 'merchandise';
        $feeProducts = array_map('intval', $this->productMap($shopId));
        $products = array_values(array_filter($cart->getProducts(true), function ($product) use ($feeProducts) {
            return !in_array((int) $product['id_product'], $feeProducts, true)
                && (!isset($product['reference']) || $product['reference'] !== self::FEE_REFERENCE);
        }));
        if (!$products) { return null; }
        $this->quoteFailure = 'native_totals';
        $view = new JooimCodOfferCart($cart, $products, $cartRules);
        $originalCart = $this->context->cart ?? null;
        $this->context->cart = $view;
        Cart::resetStaticCache();
        CartRule::cleanCache();
        try {
            // BOTH_WITHOUT_SHIPPING calculates native discounted product rows, without any fees.
            $offerTotal = Tools::ps_round((float) $view->getOrderTotal(true, Cart::BOTH_WITHOUT_SHIPPING), (int) $currency->precision);
            $total = (float) $view->getOrderTotal(true, Cart::BOTH);
        } catch (Throwable $e) {
            return null;
        } finally {
            $this->context->cart = $originalCart;
            CartRule::cleanCache();
            Cart::resetStaticCache();
        }
        $baseTotal = Tools::convertPriceFull($total, $currency, $baseCurrency);
        $baseOfferTotal = Tools::ps_round(Tools::convertPriceFull($offerTotal, $currency, $baseCurrency), (int) $baseCurrency->precision);
        if (!is_finite($total) || !is_finite($baseTotal) || !is_finite($baseOfferTotal) || $baseOfferTotal < 0) { return null; }
        $this->quoteFailure = 'matching_rule';
        $rule = JooimCodFeeCalculator::select($this->rules($shopId), $carrier->id_reference,
            Address::getZoneById((int) $cart->id_address_delivery), $currency->id, $baseTotal, $baseOfferTotal);
        if (!$rule) {
            return null;
        }
        $this->quoteFailure = 'fee_product';
        $map = $this->productMap($shopId);
        if ($rule['calculated_fee'] > 0) {
            $productId = isset($map[$rule['tax_group']]) ? (int) $map[$rule['tax_group']] : 0;
            if (!$this->feeProduct($productId, $shopId, $rule['tax_group'])) {
                return null;
            }
            $this->quoteFailure = 'fee_group_reduction';
            $groupId = Customer::getDefaultGroupId((int) $cart->id_customer);
            $categoryReduction = GroupReduction::getValueForProduct($productId, $groupId);
            if (($categoryReduction !== false && (float) $categoryReduction > 0)
                || ($categoryReduction === false && (float) Group::getReductionByIdGroup($groupId) > 0)) {
                return null;
            }
        }
        $this->quoteFailure = 'order_state';
        try { $rule['state'] = JooimCodOrderState::ensure(); }
        catch (Exception $e) { return null; }
        $state = new OrderState((int) $rule['state']);
        if (!Validate::isLoadedObject($state) || $state->deleted || $state->paid) {
            return null;
        }
        $this->quoteFailure = 'tax_calculation';
        $addressId = Configuration::get('PS_TAX_ADDRESS_TYPE') === 'id_address_invoice'
            ? $cart->id_address_invoice : $cart->id_address_delivery;
        $address = new Address((int) $addressId);
        $calculator = TaxManagerFactory::getManager($address, (int) $rule['tax_group'])->getTaxCalculator();
        $input = Tools::convertPriceFull($rule['calculated_fee'], $baseCurrency, $currency);
        $taxEnabled = !Tax::excludeTaxeOption();
        // Match native Product::getPriceStatic's configured cross-border VAT exemption.
        if (!empty($address->vat_number) && $address->id_country != Configuration::get('VATNUMBER_COUNTRY')
            && Configuration::get('VATNUMBER_MANAGEMENT')) {
            $taxEnabled = false;
        }
        $rule['fee_excl'] = $rule['tax_included'] && $taxEnabled ? $calculator->removeTaxes($input) : $input;
        $rule['fee_incl'] = $taxEnabled ? $calculator->addTaxes($rule['fee_excl']) : $rule['fee_excl'];
        $rule['total_before'] = $total;
        $rule['id_shop'] = $shopId;
        $rule['cart_rules'] = JooimCodCheckoutSnapshot::rules($cartRules);
        $this->quoteFailure = 'payable_total';
        $hasFee = count($products) !== count($cart->getProducts(true));
        $rule['payable_total'] = $hasFee || $rule['fee_incl'] <= 0 ? (float) $cart->getOrderTotal(true, Cart::BOTH) : null;
        if ($rule['payable_total'] !== null && (!is_finite($rule['payable_total']) || $rule['payable_total'] < 0)) { return null; }
        $this->quoteFailure = 'none';
        return $rule;
    }

    public function checkoutSignature(Cart $cart, array $quote)
    {
        // Authorize the goods, native coupon state and disclosed fee before any fee insertion.
        // The native payable total is calculated on POST, not supplied by the browser.
        unset($quote['payable_total']);
        $ids = array_map('intval', $this->productMap((int) $cart->id_shop));
        $goods = array_values(array_filter($cart->getProducts(true), function ($row) use ($ids) {
            return !in_array((int) $row['id_product'], $ids, true)
                && (!isset($row['reference']) || $row['reference'] !== self::FEE_REFERENCE);
        }));
        return hash_hmac('sha256', json_encode(array($cart->id, $cart->id_shop, $cart->id_customer, $cart->id_currency,
            $cart->id_address_delivery, $cart->id_address_invoice, $cart->id_carrier,
            JooimCodCheckoutSnapshot::lines($goods), $quote)), _COOKIE_KEY_);
    }

    public function hookPaymentOptions($params)
    {
        $quote = $this->quote($params['cart']);
        if (!$quote) {
            return array();
        }
        $fee = $this->context->getCurrentLocale()->formatPrice($quote['fee_incl'], $this->context->currency->iso_code);
        $option = new PrestaShop\PrestaShop\Core\Payment\PaymentOption();
        $label = $this->l('Cash on delivery').' (+'.$fee.')';
        $option->setModuleName($this->name)->setCallToActionText($label)
            ->setAction($this->context->link->getModuleLink($this->name, 'payment', array(), true))
            ->setInputs(array(
                array('name' => 'confirm_cod', 'type' => 'hidden', 'value' => '1'),
                array('name' => 'cod_token', 'type' => 'hidden', 'value' => Tools::getToken(false)),
                array('name' => 'quote_signature', 'type' => 'hidden', 'value' => $this->checkoutSignature($params['cart'], $quote)),
            ));
        $this->context->smarty->assign(array('cod_fee' => $fee, 'cod_has_cart_rules' => (bool) $quote['cart_rules']));
        $option->setAdditionalInformation($this->display(__FILE__, 'views/templates/front/payment.tpl'));
        return array($option);
    }

    public function feeFailureCode() { return $this->feeFailure; }

    public function prepareFee(Cart $cart, array $quote)
    {
        $this->feeFailure = 'shop';
        if ((int) $cart->id_shop !== (int) $this->context->shop->id
            || !isset($quote['id_shop']) || (int) $quote['id_shop'] !== (int) $cart->id_shop) {
            throw new RuntimeException('Invalid shop for fee.');
        }
        if ($quote['fee_excl'] <= 0) {
            $this->feeFailure = 'none';
            return;
        }
        $this->feeFailure = 'fee_product';
        $map = $this->productMap((int) $cart->id_shop);
        $key = (string) $quote['tax_group'];
        $product = empty($map[$key]) ? null : $this->feeProduct($map[$key], $cart->id_shop, $quote['tax_group']);
        if (!$product) {
            throw new RuntimeException('Fee product unavailable.');
        }
        $id = (int) $map[$key];
        $this->feeFailure = 'group_reduction';
        // Core group reductions also apply to service products. Fail rather than charge a different fee.
        $groupId = Customer::getDefaultGroupId((int) $cart->id_customer);
        $categoryReduction = GroupReduction::getValueForProduct($id, $groupId);
        if (($categoryReduction !== false && (float) $categoryReduction > 0)
            || ($categoryReduction === false && (float) Group::getReductionByIdGroup($groupId) > 0)) {
            throw new RuntimeException('Group discounts on fee products are not supported.');
        }
        // Replacing files at the same version does not rerun install()/upgrade hooks.
        // Repair only this module's required hook in the already validated concrete shop.
        $this->feeFailure = 'quantity_hook';
        if (!$this->isRegisteredInHook('actionCartUpdateQuantityBefore')) {
            if (!$this->registerHook('actionCartUpdateQuantityBefore', array((int) $cart->id_shop))) {
                throw new RuntimeException('Required fee hook unavailable.');
            }
            // Hook::registerHook does not invalidate the already loaded execution list.
            Cache::clean('hook_module_exec_list*');
            Cache::clean('hook_module_list');
        }
        $this->feeFailure = 'fee_stock';
        JooimCodFeeStock::ensure($product, (int) $cart->id_shop);
        $this->feeFailure = 'specific_price_save';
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
        // Native price validator rejects long float strings; storage uses DECIMAL(20,6).
        // Fixed decimal text also avoids scientific notation for small fees.
        $price->price = number_format(Tools::ps_round((float) $quote['fee_excl'], 6), 6, '.', '');
        $price->from_quantity = 1;
        $price->reduction = 0;
        $price->reduction_tax = 0;
        $price->reduction_type = 'amount';
        $price->from = '0000-00-00 00:00:00';
        $price->to = '0000-00-00 00:00:00';
        if (!$price->add()) {
            throw new RuntimeException('Fee price could not be saved.');
        }
        $this->feeFailure = 'specific_price_cache';
        SpecificPrice::flushCache();
        $this->feeFailure = 'cart_quantity_update';
        $this->addingFee = true;
        try {
            if ($cart->updateQty(1, $id, 0, false, 'up', (int) $cart->id_address_delivery) !== true) {
                throw new RuntimeException('Fee item could not be added.');
            }
        } finally {
            $this->addingFee = false;
        }
        Cart::resetStaticCache();
        $this->feeFailure = 'none';
    }

    private function ensureFeeProduct($taxGroup)
    {
        $shopId = (int) $this->context->shop->id;
        $map = $this->productMap();
        if (!empty($map[$taxGroup]) && ($existing = $this->feeProduct($map[$taxGroup], $shopId, $taxGroup))) {
            $this->localizeFeeProduct($existing, $shopId);
            return;
        }
        $product = new Product();
        $product->id_shop_default = (int) $this->context->shop->id;
        $product->id_shop_list = array($shopId);
        $product->id_category_default = (int) Configuration::get('PS_HOME_CATEGORY');
        $product->price = 0;
        $product->id_tax_rules_group = (int) $taxGroup;
        $product->active = 1;
        $product->visibility = 'none';
        // Remain non-purchasable even when the module's frontend hooks are disabled.
        $product->available_for_order = 0;
        $product->show_price = 1;
        $product->is_virtual = 1;
        $product->reference = self::FEE_REFERENCE;
        $product->out_of_stock = 1;
        foreach (Language::getLanguages(false) as $language) {
            $product->name[(int) $language['id_lang']] = $this->feeName($language);
            $product->link_rewrite[(int) $language['id_lang']] = 'cash-on-delivery-fee';
        }
        if (!$product->add() || !$product->addToCategories(array($product->id_category_default))) {
            throw new RuntimeException($this->l('Could not create fee product.'));
        }
        JooimCodFeeStock::ensure($product, $shopId);
        $map[$taxGroup] = (int) $product->id;
        if (!JooimCodShopSettings::write(self::PRODUCTS, $map, $shopId)) {
            throw new RuntimeException($this->l('Could not save fee product.'));
        }
    }

    private function feeName(array $language)
    {
        return JooimCodLanguageCatalog::message('Cash on delivery fee', $language);
    }

    private function localizeFeeProduct(Product $product, $shopId)
    {
        $product->id_shop_list = array((int) $shopId);
        $product->available_for_order = 0;
        foreach (Language::getLanguages(false) as $language) {
            $product->name[(int) $language['id_lang']] = $this->feeName($language);
        }
        if (!$product->update()) {
            throw new RuntimeException($this->l('Could not update fee product translations.'));
        }
        JooimCodFeeStock::ensure($product, $shopId);
    }

    public function upgradeShopSettings()
    {
        foreach (Shop::getShops(false, null, true) as $shopId) {
            foreach (array(self::RULES, self::PRODUCTS) as $key) {
                if (JooimCodShopSettings::exists($key, $shopId)) { continue; }
                $legacy = JooimCodShopSettings::legacyValue($key, $shopId);
                // Only exact legacy shop rows, or the original default-shop global settings.
                if ($legacy === false) {
                    $legacy = (int) $shopId === (int) Configuration::getGlobalValue('PS_SHOP_DEFAULT')
                        ? Configuration::getGlobalValue($key) : false;
                }
                $data = json_decode((string) $legacy, true);
                if (!is_array($data)) { continue; }
                if ($key === self::PRODUCTS) {
                    foreach ($data as $taxGroup => $productId) {
                        if (!$this->feeProduct($productId, $shopId, $taxGroup)) { unset($data[$taxGroup]); }
                    }
                }
                if (!JooimCodShopSettings::write($key, $data, $shopId)) { return false; }
            }
            foreach ($this->productMap($shopId) as $taxGroup => $productId) {
                $product = $this->feeProduct($productId, $shopId, $taxGroup);
                if ($product) { $this->localizeFeeProduct($product, $shopId); }
            }
        }
        return true;
    }

    private function renderShopOverview()
    {
        $html = '<div class="panel"><h3>'.$this->l('Multishop settings').'</h3><p>'.$this->l('Each shop has independent rules and fee products. Select a shop to configure cash on delivery.').'</p>';
        $scope = array_map('intval', Shop::getContextListShopID());
        foreach (Shop::getShops(true) as $shop) {
            $shopId = (int) $shop['id_shop'];
            if (!in_array($shopId, $scope, true) || !$this->context->employee->hasAuthOnShop($shopId)) { continue; }
            $url = AdminController::$currentIndex.'&configure='.$this->name.'&token='.Tools::getAdminTokenLite('AdminModules').'&setShopContext=s-'.$shopId;
            $html .= '<p><a href="'.htmlspecialchars($url, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($shop['name'], ENT_QUOTES, 'UTF-8').'</a> — '.$this->l('Rules').': '.count($this->rules($shopId)).'</p>';
        }
        return $html.'</div>';
    }

    public function getContent()
    {
        require_once __DIR__.'/classes/PortfolioAdmin.php';
        require_once __DIR__.'/classes/RulesAdmin.php';
        if (Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return JooimPortfolioAdmin::render($this, $this->portfolioContent(), $this->context, isset($this->_path) ? $this->_path : '/modules/'.$this->name.'/');
        }
        if (!JooimPortfolioAdmin::authorize($this, array('saveJooimCod','deleteJooimCod'), $this->context)) {
            return $this->displayError($this->l('Invalid request.'));
        }
        return JooimPortfolioAdmin::render($this, $this->portfolioContent(), $this->context, isset($this->_path) ? $this->_path : '/modules/'.$this->name.'/');
    }

    private function portfolioContent()
    {
        if (Shop::getContext() !== Shop::CONTEXT_SHOP) {
            $error = (Tools::isSubmit('saveJooimCod') || Tools::isSubmit('deleteJooimCod'))
                ? $this->displayError($this->l('Select a shop to edit its rules.')) : '';
            return $error.$this->renderJooboxSupportPanel().$this->renderUpdateCheckPanel().'<!--jooim-settings-->'.$this->renderShopOverview();
        }
        $output = '';
        $failedSave = false;
        if (Tools::isSubmit('saveJooimCod') || Tools::isSubmit('deleteJooimCod')) {
            if (!hash_equals(Tools::getAdminTokenLite('AdminModules'), (string) Tools::getValue('token'))
                || (int) Tools::getValue('settings_shop_id') !== (int) $this->context->shop->id) {
                return $this->displayError($this->l('Invalid request.'));
            }
            $db = Db::getInstance();
            $lock = substr('jooim_cod_rules_'.hash('sha256', _DB_NAME_._DB_PREFIX_.(int)$this->context->shop->id), 0, 64);
            $locked = false;
            try {
                $locked = (int)$db->getValue("SELECT GET_LOCK('".pSQL($lock)."', 0)") === 1;
                if (!$locked) { throw new RuntimeException($this->l('Rules are being updated. Please try again.')); }
                Configuration::loadConfiguration();
                $rules = $this->rules();
                $revision = Tools::getValue('rules_revision');
                if (!is_string($revision) || !hash_equals(JooimCodRulesAdmin::revision($rules), $revision)) {
                    throw new InvalidArgumentException($this->l('Rule settings changed. Reload the list and try again.'));
                }
                $index = filter_var(Tools::getValue('rule_id', -1), FILTER_VALIDATE_INT);
                if ($index === false || $index < -1 || ($index >= 0 && !isset($rules[$index]))) {
                    throw new InvalidArgumentException($this->l('Invalid rule.'));
                }
                if (Tools::isSubmit('deleteJooimCod')) {
                    if ($index < 0 || Tools::getValue('confirm_delete') !== '1') {
                        throw new InvalidArgumentException($this->l('Select a rule.'));
                    }
                    unset($rules[$index]);
                    $rules = array_values($rules);
                } else {
                    $failedSave = true;
                    $rule = $this->readRule();
                    $this->ensureFeeProduct($rule['tax_group']);
                    if ($index < 0) {
                        $rules[] = $rule;
                    } else {
                        $rules[$index] = $rule;
                    }
                }
                if (!JooimCodShopSettings::write(self::RULES, $rules, (int) $this->context->shop->id)) {
                    throw new RuntimeException($this->l('Could not save rules.'));
                }
                $failedSave = false;
                $output .= $this->displayConfirmation($this->l('Settings updated.'));
            } catch (Exception $e) {
                $output .= $this->displayError(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
            } finally {
                if ($locked) { $db->getValue("SELECT RELEASE_LOCK('".pSQL($lock)."')"); }
            }
        }
        return $output.$this->renderJooboxSupportPanel().$this->renderUpdateCheckPanel().'<!--jooim-settings-->'.$this->renderRules($failedSave);
    }

    private function readRule()
    {
        $rule = array();
        foreach (array('fee', 'minimum', 'maximum', 'free_from') as $field) {
            $raw = str_replace(',', '.', (string) Tools::getValue($field));
            if (!is_numeric($raw) || !is_finite((float) $raw) || (float) $raw < 0 || (float) $raw > 100000000) {
                throw new InvalidArgumentException($this->l('Invalid amount.'));
            }
            $rule[$field] = (float) $raw;
        }
        $rule['type'] = (string) Tools::getValue('type');
        if (!in_array($rule['type'], array('fixed', 'percent'), true)
            || ($rule['type'] === 'percent' && $rule['fee'] > 100)
            || ($rule['maximum'] > 0 && $rule['maximum'] < $rule['minimum'])) {
            throw new InvalidArgumentException($this->l('Invalid fee type or range.'));
        }
        $carrier = new Carrier((int) Tools::getValue('carrier'));
        $zone = new Zone((int) Tools::getValue('zone'));
        $state = new OrderState(JooimCodOrderState::ensure());
        $taxGroup = (int) Tools::getValue('tax_group');
        if (!Validate::isLoadedObject($carrier) || $carrier->deleted
            || !$carrier->isAssociatedToShop((int) $this->context->shop->id) || !Validate::isLoadedObject($zone)
            || !Validate::isLoadedObject($state) || $state->deleted || $state->paid
            || ($taxGroup !== 0 && !Validate::isLoadedObject(new TaxRulesGroup($taxGroup)))) {
            throw new InvalidArgumentException($this->l('Invalid carrier, zone, unpaid order state or tax group.'));
        }
        $rule['carrier'] = (int) $carrier->id_reference;
        $rule['zone'] = (int) $zone->id;
        $rule['state'] = (int) $state->id;
        $rule['tax_group'] = $taxGroup;
        $rule['currencies'] = array_values(array_unique(array_map('intval', (array) Tools::getValue('currencies', array()))));
        if (!$rule['currencies']) {
            throw new InvalidArgumentException($this->l('Select at least one currency.'));
        }
        foreach ($rule['currencies'] as $id) {
            $currency = new Currency($id);
            if (!Validate::isLoadedObject($currency) || !$currency->active || $currency->deleted
                || !$currency->isAssociatedToShop((int) $this->context->shop->id)) {
                throw new InvalidArgumentException($this->l('Invalid currency.'));
            }
        }
        $rule['active'] = (int) (Tools::getValue('active') === '1');
        $rule['tax_included'] = (int) (Tools::getValue('tax_included') === '1');
        return $rule;
    }

    private function renderRules($failedSave = false)
    {
        $path = isset($this->_path) ? $this->_path : '/modules/'.$this->name.'/';
        return (new JooimCodRulesAdmin($this, $this->context, $path))->render($failedSave);
    }

    public function hookDisplayPaymentReturn($params)
    {
        if (empty($params['order']) || $params['order']->module !== $this->name) { return ''; }
        return '<p>'.htmlspecialchars($this->l('Pay the order total to the carrier on delivery.'), ENT_QUOTES, 'UTF-8').'</p>';
    }

    public function hookDisplayFooter($params)
    {
        $this->context->smarty->assign('joobox_home_url', 'https://joobox.eu/');
        return $this->display(__FILE__, 'views/templates/hook/footer_attribution.tpl');
    }
}
