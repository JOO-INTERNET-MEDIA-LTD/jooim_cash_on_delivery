<?php
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) { throw new ErrorException($message, 0, $severity, $file, $line); });
require_once __DIR__.'/../classes/FeeCalculator.php';
$count = 0;
function check($condition, $message) {
    global $count;
    ++$count;
    if (!$condition) { throw new RuntimeException($message); }
}
function near($actual, $expected, $message) { check(abs($actual - $expected) < 0.000001, $message); }
$rule = array('carrier' => 7, 'zone' => 2, 'currencies' => array(1, 3), 'active' => 1, 'type' => 'fixed',
    'fee' => 4, 'minimum' => 20, 'maximum' => 200, 'free_from' => 100, 'state' => 12, 'tax_group' => 5, 'tax_included' => 1);
$select = function ($total, $rules = null, $carrier = 7, $zone = 2, $currency = 1) use ($rule) {
    return JooimCodFeeCalculator::select($rules === null ? array($rule) : $rules, $carrier, $zone, $currency, $total);
};
check($select(19.99) === null, 'Minimum rejects below boundary');
near($select(20)['calculated_fee'], 4, 'Minimum includes boundary');
near($select(99.99)['calculated_fee'], 4, 'Fee below free threshold');
near($select(100)['calculated_fee'], 0, 'Free includes boundary');
check($select(200) !== null, 'Maximum includes boundary');
check($select(200.01) === null, 'Maximum rejects above boundary');
check($select(30, null, 8) === null, 'Carrier restriction');
check($select(30, null, 7, 3) === null, 'Zone restriction');
check($select(30, null, 7, 2, 2) === null, 'Currency restriction');
check($select(30, null, 7, 2, 3) !== null, 'Second allowed currency');
$inactive = array_replace($rule, array('active' => 0));
check($select(30, array($inactive)) === null, 'Inactive rule');
$percent = array_replace($rule, array('type' => 'percent', 'fee' => 2.5, 'maximum' => 0, 'free_from' => 0));
near($select(123.45, array($percent))['calculated_fee'], 3.08625, 'Percentage preserves calculation precision');
near($select(300, array($percent))['calculated_fee'], 7.5, 'Zero maximum/free disable limits');
near($select(30, array($rule, $percent))['calculated_fee'], 4, 'First matching rule wins');
near($select(30, array($inactive, $percent))['calculated_fee'], 0.75, 'Skip inactive priority');

// Contract doubles, not a PrestaShop/MySQL integration runtime.
define('_PS_VERSION_', '8.2.0');
define('_DB_NAME_', 'contract_database');
define('_DB_PREFIX_', 'contract_');
#[AllowDynamicProperties] class PaymentModule {
    public $quantityHookRegistered = true;
    public $hookRegistrationAllowed = true;
    public $hookRegistrationCalls = array();
    public function isRegisteredInHook($hook) { return $this->quantityHookRegistered; }
    public function registerHook($hook, $shops = null) {
        $this->hookRegistrationCalls[]=array($hook,$shops);
        if (!$this->hookRegistrationAllowed) { return false; }
        $this->quantityHookRegistered=true;return true;
    }
    public function l($text, $specific = false, $locale = null) {
        if ($locale === null) { return $text; }
        $GLOBALS['_MODULES'] = array('temporary_locale' => $locale);
        $GLOBALS['_MODULE'] = array('temporary_locale' => $locale);
        $catalogue = json_decode(file_get_contents(__DIR__.'/../tools/translations.json'), true);
        return $catalogue[$text][substr($locale, 0, 2)] ?? $text;
    }
    public function display($file,$template) { return '<div class="jooim-cod-payment-information"></div>'; }
    public function displayError($text) { return $text; }
    public function displayConfirmation($text) { return $text; }
}
class Module {
    public static $vatFixture;
    public static $payments = array(array('name' => 'jooim_cash_on_delivery'));
    public static function getPaymentModules() { return self::$payments; }
    public static function isEnabled($name) { return $name === 'jooim_vat_manager' && self::$vatFixture !== null; }
    public static function getInstanceByName($name) { return self::isEnabled($name) ? self::$vatFixture : null; }
}
#[AllowDynamicProperties] class ModuleFrontController {
    public $auth = false;
    // Native PS8/9 FrontController::init authentication gate (other initialization is synthetic).
    public function init() {
        if ($this->auth && !$this->context->customer->isLogged()) { Tools::redirect('authentication'); }
    }
    public function initContent() {}
    public function setTemplate($template) { $this->template=$template; }
}
class OrderController {}
class CartController {}
class PrestaShopLogger { public static $logs=array();public static $fail=false;public static function addLog($message,$severity=1){if(self::$fail){throw new RuntimeException('Synthetic logger unavailable');}self::$logs[]=array($message,$severity);} }
class PrestaShopException extends Exception {}
class Shop {
    const CONTEXT_SHOP = 1;
    const CONTEXT_GROUP = 2;
    const CONTEXT_ALL = 4;
    public static $scope = self::CONTEXT_SHOP;
    public static $feature = true;
    public static $data = array(1 => array('id_shop' => 1, 'id_shop_group' => 1, 'name' => 'Shop A'),
        2 => array('id_shop' => 2, 'id_shop_group' => 1, 'name' => 'Shop B'),
        3 => array('id_shop' => 3, 'id_shop_group' => 2, 'name' => 'Shop C'));
    public $id; public $id_shop_group; public $name;
    public function __construct($id) { $this->id = $id; $this->id_shop_group = self::$data[$id]['id_shop_group']; $this->name = self::$data[$id]['name']; }
    public static function getShops($active = true, $group = null, $ids = false) { return $ids ? array_keys(self::$data) : self::$data; }
    public static function getContext() { return self::$scope; }
    public static function getContextListShopID() { return self::$scope === self::CONTEXT_GROUP ? array(1, 2) : array(1, 2, 3); }
}
class Configuration {
    public static function loadConfiguration() {}
    public static $values = array('PS_CURRENCY_DEFAULT' => 1, 'PS_TAX_ADDRESS_TYPE' => 'id_address_delivery', 'PS_SHOP_DEFAULT' => 1, 'JOOIM_COD_ORDER_STATE'=>12, 'PS_LANG_DEFAULT'=>1);
    public static $shops = array();
    public static $groups = array();
    public static function get($key, $lang = null, $group = null, $shop = null, $default = false) {
        $shop = !Shop::$feature ? 0 : ($shop === null ? 1 : $shop);
        $group = !Shop::$feature ? 0 : ($group === null ? 1 : $group);
        return self::$shops[$shop][$key] ?? self::$groups[$group][$key] ?? self::$values[$key] ?? $default;
    }
    public static function getGlobalValue($key) { return self::get($key, null, 0, 0); }
    public static function hasKey($key, $lang = null, $group = null, $shop = null) {
        if ($shop) { return isset(self::$shops[$shop][$key]); }
        if ($group) { return isset(self::$groups[$group][$key]); }
        return isset(self::$values[$key]);
    }
    public static function updateGlobalValue($key, $value) { self::$values[$key] = $value; return true; }
}
class Validate {
    public static function isLoadedObject($object) { return !empty($object->id); }
    // Exact native PS8.2/9.0 Validate::isNegativePrice rule; rejects excessive float decimals.
    public static function isNegativePrice($price) { return preg_match('/^[-]?[0-9]{1,10}(\.[0-9]{1,9})?$/', $price); }
}
class Order {
    public static $ordered = false;
    public static function getIdByCartId($id) { return self::$ordered ? 42 : 0; }
    public static function getCartIdStatic($order, $customer) { return $order === 42 && $customer === 1 ? 10 : 0; }
}
class Customer {
    public static $owns = true;
    public static function customerHasAddress($customer, $address) { return self::$owns; }
    public static function getDefaultGroupId($id) { return 1; }
}
class Carrier {
    const ALL_CARRIERS=5;
    public static function getCarriers(...$args){return array(array('id_carrier'=>11,'id_reference'=>7,'name'=>'DPD &amp; Parcel'));}
    public $id; public $id_reference = 7; public $active = true; public $deleted = false;
    public function __construct($id) { $this->id = $id; }
    public static $shops = array(1, 2, 3);
    public function isAssociatedToShop($shop) { return in_array($shop, self::$shops, true); }
}
class Currency {
    public static function getCurrencies(...$args){return array(array('id_currency'=>1,'iso_code'=>'EUR'),array('id_currency'=>3,'iso_code'=>'CZK'));}
    public $id; public $iso_code; public $conversion_rate; public $precision = 2; public $active = true; public $deleted = false;
    public static $shops = array(1, 2, 3);
    public function isAssociatedToShop($shop) { return in_array($shop, self::$shops, true); }
    public function __construct($id) { $this->id = $id; $this->iso_code=$id===3?'CZK':'EUR'; $this->conversion_rate = $id === 3 ? 25 : 1; }
}
class Address {
    public $id; public $vat_number; public $id_country;
    public static $vat = ''; public static $country = 1;
    public function __construct($id) { $this->id = $id; $this->vat_number = self::$vat; $this->id_country = self::$country; }
    public static function getZoneById($id) { return 2; }
}
#[AllowDynamicProperties] class OrderState {
    public static $rows=array(), $saves=0, $failSave=false, $forcePaid=false, $legacy=true;
    public $id=0, $paid=false, $deleted=false, $module_name='', $logable=false, $send_email=false, $name=array(), $template=array();
    public function __construct($id=0) {
        if(isset(self::$rows[$id])){foreach(self::$rows[$id] as $key=>$value){$this->$key=$value;}}
        elseif($id===12 && self::$legacy){$this->id=12;$this->module_name='jooim_cash_on_delivery';$this->logable=true;$this->send_email=true;foreach(Language::getLanguages(false) as $l){$this->name[$l['id_lang']]='Cash on delivery order';$this->template[$l['id_lang']]='order_conf';}}
        elseif($id){$this->id=$id;}
        if(self::$forcePaid){$this->paid=true;}
    }
    public function save(){++self::$saves;if(self::$failSave){return false;}if(!$this->id){$this->id=100+count(self::$rows);}self::$rows[$this->id]=get_object_vars($this);return true;}
    public static function getOrderStates($lang){
        $result=self::$legacy?array(array('id_order_state'=>12,'name'=>'Awaiting COD','paid'=>false,'module_name'=>'jooim_cash_on_delivery'),array('id_order_state'=>13,'name'=>'Paid','paid'=>true)):array();
        foreach(self::$rows as $id=>$row){$row['id_order_state']=$id;$row['name']=$row['name'][$lang]??'Cash on delivery order';$result[]=$row;}return $result;
    }
}
#[AllowDynamicProperties] class Product {
    public $id; public $available_for_order = true; public $active = true; public $is_virtual = true; public $id_tax_rules_group = 5;
    public $id_shop_default; public $reference; public $name = array(); public $id_shop_list = array();
    public static $owners = array(88 => 1, 188 => 2, 288 => 3);
    public static $updates = array();
    public function __construct($id, $full = false, $lang = null, $shop = null) {
        $this->id = $id;
        $this->id_shop_default = self::$owners[$id] ?? 1;
        $this->reference = isset(self::$owners[$id]) ? 'JOOIM-COD-SERVICE' : 'ORDINARY';
    }
    public function isAssociatedToShop($shop) { return $this->id_shop_default === (int) $shop; }
    public function update() { self::$updates[$this->id] = array($this->name, $this->id_shop_list); return true; }
}
class Language {
    public static function getLanguages($active = true) {
        return array(array('id_lang' => 1, 'iso_code' => 'en', 'locale' => 'en-US'), array('id_lang' => 2, 'iso_code' => 'sk', 'locale' => 'sk-SK'),
            array('id_lang' => 3, 'iso_code' => 'cs', 'locale' => 'cs-CZ'), array('id_lang' => 4, 'iso_code' => 'de', 'locale' => 'de-DE'),
            array('id_lang' => 5, 'iso_code' => 'fr', 'locale' => 'fr-FR'), array('id_lang' => 6, 'iso_code' => 'pl', 'locale' => 'pl-PL'),
            array('id_lang' => 7, 'iso_code' => 'ar', 'locale' => 'ar-SA'));
    }
}
class StockAvailable {
    public static $quantities=array(),$ordering=array(),$writes=array(),$fail=false;
    public static function getQuantityAvailableByProduct($id,$attribute=null,$shop=null){return self::$quantities[$shop][$id]??1000000000;}
    public static function outOfStock($id,$shop=null){return self::$ordering[$shop][$id]??1;}
    public static function setQuantity($id,$attribute,$quantity,$shop=null,$movement=true){self::$writes[]=array('quantity',$id,$shop,$quantity,$movement);if(!self::$fail){self::$quantities[$shop][$id]=$quantity;}}
    public static function setProductOutOfStock($id,$value,$shop=null){self::$writes[]=array('ordering',$id,$shop,$value);if(!self::$fail){self::$ordering[$shop][$id]=$value;}}
}
class GroupReduction { public static function getValueForProduct($id, $group) { return false; } }
class Group { public static $reduction = 0; public static function getReductionByIdGroup($id) { return self::$reduction; } }
class Tax { public static $excluded = false; public static function excludeTaxeOption() { return self::$excluded; } }
class TaxManagerFactory {
    public static function getManager($address, $group) { return new self(); }
    public function getTaxCalculator() { return $this; }
    public function removeTaxes($amount) { return $amount / 1.23; }
    public function addTaxes($amount) { return $amount * 1.23; }
}
class JooimCodTestRedirect extends RuntimeException {}
class Tools {
    public static function ps_round($amount, $precision) { return round($amount, $precision); }
    public static function getToken($page = true) { return hash('sha256', __FILE__.'checkout-csrf'); }
    public static function redirect($url) { throw new JooimCodTestRedirect($url); }
    public static $input = array();
    public static function convertPriceFull($amount, $from, $to) { return $amount * $to->conversion_rate / $from->conversion_rate; }
    public static function getValue($key, $default = false) { return self::$input[$key] ?? $default; }
    public static function isSubmit($key) { return isset(self::$input[$key]); }
    public static function getAdminTokenLite($name) { return hash('sha256', __FILE__.$name); }
}
class AdminController { public static $currentIndex = 'index.php?controller=AdminModules'; }
class Db {
    public static $locked = true; public static $instance;
    public static function getInstance() { return self::$instance ?: (self::$instance = new self()); }
    public function getValue($sql) {
        if (strpos($sql, 'configuration`') !== false) {
            preg_match("/name='([^']+)' AND id_shop=(\d+)/", $sql, $match);
            return Configuration::$shops[(int) $match[2]][$match[1]] ?? false;
        }
        return self::$locked ? 1 : 0;
    }
}
function pSQL($value) { return $value; }
#[AllowDynamicProperties] class SpecificPrice {
    public static $prices = array();
    public static $failAdd = false;
    public function add() { if (!Validate::isNegativePrice($this->price)) { throw new PrestaShopException('Synthetic SpecificPrice price validation failure'); } if (self::$failAdd) { return false; } self::$prices[$this->id_cart][$this->id_product] = $this->price; return true; }
    public static function deleteByIdCart($cart, $product, $attribute) { unset(self::$prices[$cart][$product]); }
    public static function flushCache() {}
}
class Context { public static function getContext() { return (object) array('language'=>(object) array('iso_code'=>'en')); } }
class CartRule {
    const FILTER_ACTION_ALL=1;
    public $id=1,$valid=true,$reduction_percent=0,$reduction_amount=0,$reduction_product=0,$free_shipping=0;
    public function checkValidity($context,$already=false,$display=true) { return $this->valid ? false : 'Invalid test coupon'; }
    public static function cleanCache() {}
}
class Cache { public static $cleaned=array();public static function clean($pattern) { self::$cleaned[]=$pattern; } }
class Cart {
    public function __construct() {}
    const BOTH = 3;
    const ONLY_PRODUCTS = 1;
    const BOTH_WITHOUT_SHIPPING = 4;
    public $id = 10; public $id_customer = 1; public $id_address_delivery = 2; public $id_address_invoice = 3;
    public $id_shop = 1; public $id_currency = 1; public $id_carrier = 11;
    public $discounts = array(); public $packages = 1; public $virtual = false; public $items = array(99 => 30);
    public $shipping = 0; public $wrapping = 0; public $productDiscount = 0;
    public function getProducts($refresh = false) {
        $result = array();
        foreach ($this->items as $id => $value) { $result[] = array('id_product' => $id, 'reference' => isset(Product::$owners[$id]) ? 'JOOIM-COD-SERVICE' : 'ORDINARY'); }
        return $result;
    }
    public function getCartRules() { return $this->discounts; }
    public function isVirtualCart() { return $this->virtual; }
    public function getPackageList() { return array(array_fill(0, $this->packages, array())); }
    public function getOrderTotal($tax, $type, $products = null) {
        $items=$this->items;
        if ($products !== null) { $items=array_intersect_key($items,array_flip(array_column($products,'id_product'))); }
        if ($tax && !Tax::$excluded) {
            foreach ($items as $id=>$price) { if (isset(Product::$owners[$id])) { $items[$id]=$price*1.23; } }
        }
        $total=max(0,array_sum($items)-$this->productDiscount);$shipping=$this->shipping;
        if ($type!==self::ONLY_PRODUCTS) {
            foreach($this->discounts as $row) {
                if (!isset($row['obj'])) { continue; }
                $rule=$row['obj'];
                $total=max(0,$total*(1-$rule->reduction_percent/100)-$rule->reduction_amount);
                if ($rule->free_shipping) { $shipping=0; }
            }
        }
        return in_array($type,array(self::ONLY_PRODUCTS,self::BOTH_WITHOUT_SHIPPING),true)?$total:$total+$shipping+$this->wrapping;
    }
    public function deleteProduct($product, $attribute) { unset($this->items[$product]); }
    public function updateQty($qty, $product, $attribute, $custom, $operator, $address) {
        $this->items[$product] = SpecificPrice::$prices[$this->id][$product]; return true;
    }
    public static function resetStaticCache() {}
}
eval('namespace PrestaShop\\PrestaShop\\Core\\Payment; class PaymentOption {
    public $inputs=array(),$action,$label,$additional;
    public function setModuleName($name){return $this;}
    public function setAction($action){$this->action=$action;return $this;}
    public function setCallToActionText($label){$this->label=$label;return $this;}
    public function setInputs($inputs){$this->inputs=$inputs;return $this;}
    public function getInputs(){return $this->inputs;}
    public function setAdditionalInformation($information){$this->additional=$information;return $this;}
}');
require_once __DIR__.'/../jooim_cash_on_delivery.php';
$module = (new ReflectionClass('Jooim_cash_on_delivery'))->newInstanceWithoutConstructor();
$module->name = 'jooim_cash_on_delivery';
$module->active = true;
$module->context = (object) array('shop' => new Shop(1), 'controller' => new stdClass());
JooimCodShopSettings::write('JOOIM_COD_RULES', array($rule), 1);
JooimCodShopSettings::write('JOOIM_COD_PRODUCTS', array(5 => 88), 1);
$cart = new Cart();
$q = $module->quote($cart);
near($q['fee_incl'], 4, 'Inclusive input uses native tax calculator');
near($q['fee_excl'], 4 / 1.23, 'Exclusive component');
$module->prepareFee($cart, $q);
near(SpecificPrice::$prices[10][88], 4 / 1.23, 'Fee price scoped to cart');
check(isset($cart->items[88]), 'Fee exists before core validation');
Order::$ordered = true;
$module->removePendingFee($cart);
check(isset($cart->items[88]), 'Ordered fee is never removed by checkout cleanup');
$cart->items[99] = 50;
near($cart->getOrderTotal(false, Cart::BOTH), 50 + 4 / 1.23, 'Native line remains in cart recalculation after changing another line');
Order::$ordered = false;
Db::$locked = false;
$module->removePendingFee($cart);
check(isset($cart->items[88]), 'Concurrent validation lock prevents cleanup');
Db::$locked = true;
$module->removePendingFee($cart);
check(!isset($cart->items[88]) && !isset(SpecificPrice::$prices[10][88]), 'Abandoned fee and price removed together');
$cart->id_currency = 3;
$cart->items[99] = 750;
$q = $module->quote($cart);
near($q['fee_incl'], 100, 'Fixed fee converts to second currency');
$exclusive = array_replace($rule, array('tax_included' => 0));
JooimCodShopSettings::write('JOOIM_COD_RULES', array($exclusive), 1);
near($module->quote($cart)['fee_incl'], 123, 'Exclusive input adds taxes after currency conversion');
Tax::$excluded = true;
near($module->quote($cart)['fee_incl'], 100, 'Tax exemption');
Tax::$excluded = false;
Configuration::$values['VATNUMBER_MANAGEMENT'] = 1;
Configuration::$values['VATNUMBER_COUNTRY'] = 1;
Address::$vat = 'fixture-vat'; Address::$country = 2;
near($module->quote($cart)['fee_incl'], 100, 'Cross-border VAT exemption follows native product pricing');
Address::$country = 1;
near($module->quote($cart)['fee_incl'], 123, 'Domestic VAT number does not suppress taxes');
Address::$vat = ''; Address::$country = 2;
near($module->quote($cart)['fee_incl'], 123, 'No VAT number does not suppress taxes');
Address::$vat = 'fixture-vat'; Configuration::$values['VATNUMBER_MANAGEMENT'] = 0;
near($module->quote($cart)['fee_incl'], 123, 'Disabled native VAT management does not suppress taxes');
Address::$vat = ''; Address::$country = 1;
$cart->discounts = array(array('id' => 1)); check($module->quote($cart) === null, 'Cart discounts fail safely'); $cart->discounts = array();
$cart->packages = 2; check($module->quote($cart) === null, 'Split packages fail safely'); $cart->packages = 1;
$cart->virtual = true; check($module->quote($cart) === null, 'Virtual-only carts rejected'); $cart->virtual = false;
Customer::$owns = false; check($module->quote($cart) === null, 'Foreign address rejected'); Customer::$owns = true;
OrderState::$forcePaid = true; check($module->quote($cart) === null, 'Paid initial state rejected'); OrderState::$forcePaid = false;
Group::$reduction = 10; check($module->quote($cart) === null, 'Group discount cannot silently reduce the fee'); Group::$reduction = 0;
Order::$ordered = true; check($module->quote($cart) === null, 'Already ordered cart rejected'); Order::$ordered = false;
Module::$payments = array(); check($module->quote($cart) === null, 'Core payment restrictions honored');
$service = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('product' => $service));
check($service->available_for_order === false, 'Direct frontend add of hidden zero-price service blocked');
$ordinary = new Product(99);
$module->hookActionCartUpdateQuantityBefore(array('product' => $ordinary));
check($ordinary->available_for_order === true, 'Ordinary products unaffected');
$module->context->cart = $cart;
$module->context->controller = (object) array();
Db::$locked = false;
$blocked = false;
try { $module->hookActionFrontControllerInitAfter(array()); }
catch (PrestaShopException $e) { $blocked = true; }
check($blocked, 'Other payment processing cannot continue while COD lock is busy');
Db::$locked = true;

// Shop isolation: different rules, base currencies and fee products in the same installation.
Module::$payments = array(array('name' => $module->name));
$cartA = new Cart();
$cartB = new Cart(); $cartB->id = 20; $cartB->id_shop = 2;
$cartC = new Cart(); $cartC->id = 30; $cartC->id_shop = 3;
$ruleB = array_replace($rule, array('fee' => 225, 'minimum' => 0, 'maximum' => 0, 'free_from' => 0));
JooimCodShopSettings::write($module::RULES, array($rule), 1);
JooimCodShopSettings::write($module::RULES, array($ruleB), 2);
JooimCodShopSettings::write($module::PRODUCTS, array(5 => 188), 2);
Configuration::$shops[2]['PS_CURRENCY_DEFAULT'] = 3;
Configuration::$values[$module::RULES] = json_encode(array($rule));
Configuration::$groups[2][$module::RULES] = json_encode(array($ruleB));
$module->context->shop = new Shop(1);
$quoteA = $module->quote($cartA);
near($quoteA['fee_incl'], 4, 'Shop A retains its independent fee');
$module->prepareFee($cartA, $quoteA);
$module->context->shop = new Shop(2);
$quoteB = $module->quote($cartB);
near($quoteB['fee_incl'], 9, 'Shop B uses its own rule and base currency');
check($quoteB['id_shop'] === 2, 'Quote explicitly bound to its shop');
$module->prepareFee($cartB, $quoteB);
check(isset(SpecificPrice::$prices[20][188]) && !isset(SpecificPrice::$prices[20][88]), 'Shop B uses its own native fee product');
$rejected = false;
try { $module->prepareFee($cartB, $quoteA); } catch (RuntimeException $e) { $rejected = true; }
check($rejected, 'Quote from another shop rejected');
$module->context->shop = new Shop(1);
check($module->quote($cartB) === null, 'Quote refuses cart from another context shop');
$beforeB = $cartB->items;
check($module->removePendingFee($cartB) === false && $cartB->items === $beforeB, 'Foreign cart cleanup rejected without changes');
JooimCodShopSettings::write($module::PRODUCTS, array(5 => 188), 1);
check($module->quote($cartA) === null, 'Foreign fee product cannot be reused by another shop');
JooimCodShopSettings::write($module::PRODUCTS, array(5 => 88), 1);
$module->context->shop = new Shop(2);
$cartB->items[88] = 0;
$module->removePendingFee($cartB);
check(!isset($cartB->items[88]) && !isset($cartB->items[188]), 'Copied fee from another shop removed on reorder');
check(isset($cartA->items[88]) && isset(SpecificPrice::$prices[10][88]), 'Shop B cleanup does not alter shop A cart or price');
Carrier::$shops = array(1);
check($module->quote($cartB) === null, 'Carrier must be associated with current shop');
Carrier::$shops = array(1, 2, 3);
Currency::$shops = array(1);
check($module->quote($cartB) === null, 'Currency must be associated with current shop');
Currency::$shops = array(1, 2, 3);
$module->context->shop = new Shop(3);
check($module->rules() === array() && $module->productMap() === array(), 'New shop does not inherit global or group rules/products');
check($module->quote($cartC) === null, 'Unconfigured shop cannot offer a fee from a different shop');
Shop::$feature = false;
JooimCodShopSettings::write($module::RULES, array($ruleB), 3);
check(JooimCodShopSettings::exists($module::RULES, 3), 'Shop key written with feature disabled is globally discoverable');
Shop::$feature = true;
check($module->rules(3) === array($ruleB) && $module->rules(1) === array($rule), 'Feature toggle retains independent shop keys');
JooimCodShopSettings::write($module::RULES, array(), 3);
$module->context->shop = new Shop(1);
$module->context->cart = $cartB;
$rejected = false;
try { $module->hookActionFrontControllerInitAfter(array()); } catch (PrestaShopException $e) { $rejected = true; }
check($rejected, 'Frontend rejects foreign cart before acquiring lock or cleanup');

// Legacy upgrade: exact rows take precedence, globals belong only to default shop.
Configuration::$values = array('PS_CURRENCY_DEFAULT' => 1, 'PS_SHOP_DEFAULT' => 1,
    $module::RULES => json_encode(array($rule)), $module::PRODUCTS => json_encode(array(5 => 88, 0 => 188)));
Configuration::$shops = array(2 => array($module::RULES => json_encode(array($ruleB)), $module::PRODUCTS => json_encode(array(5 => 188))));
$_MODULES = array('admin_language' => 'en');
$_MODULE = array('admin_language' => 'en');
Shop::$feature = false;
check($module->upgradeShopSettings(), 'Legacy upgrade succeeds while multishop is disabled');
check($module->rules(1) === array($rule), 'Legacy globals copied only to default shop');
check($_MODULES === array('admin_language' => 'en') && $_MODULE === array('admin_language' => 'en'), 'Per-language product names preserve active admin translation globals');
check($module->rules(2) === array($ruleB), 'Exact legacy shop settings preserved with multishop disabled');
Shop::$feature = true;
check($module->rules(1) === array($rule) && $module->rules(2) === array($ruleB), 'Distinct upgraded settings retained after enabling multishop');
check($module->rules(3) === array(), 'Group/global fallback not copied to unconfigured shop');
check($module->productMap(1) === array(5 => 88), 'Legacy map excludes products belonging to another shop');
check($module->productMap(2) === array(5 => 188), 'Own legacy product retained');
check(Product::$updates[88][1] === array(1) && Product::$updates[188][1] === array(2), 'Product translation updates target only owner shop');
check(Product::$updates[88][0][1] === 'Cash on delivery fee' && Product::$updates[88][0][2] === 'Poplatok za dobierku', 'Product names use each language instead of admin language');
check(Product::$updates[88][0][7] === 'Cash on delivery fee', 'Unsupported product language falls back to English');
$stored = Configuration::$values;
check($module->upgradeShopSettings() && Configuration::$values === $stored, 'Repeated upgrade is idempotent');
JooimCodShopSettings::write($module::RULES, array(), 1);
check($module->rules(1) === array() && $module->rules(2) === array($ruleB), 'Empty shop rules do not fall back to another shop');
$stored = Configuration::$values;
check($module->upgradeShopSettings() && Configuration::$values === $stored, 'Upgrade does not restore intentionally empty rules');

// Admin requests cannot write into the wrong shop after context switching.
class JooimCodAdminContractModule extends Jooim_cash_on_delivery {
    protected function renderJooboxSupportPanel() { return ''; }
    protected function renderUpdateCheckPanel() { return ''; }
}
$admin = (new ReflectionClass('JooimCodAdminContractModule'))->newInstanceWithoutConstructor();
$admin->name = $module->name;
$admin->displayName = 'Cash on Delivery – COD Payment';
$admin->version = '1.00.00';
$admin->context = (object) array('shop' => new Shop(2), 'employee' => new class {
    public function hasAuthOnShop($id) { return $id === 1; }
});
Tools::$input = array('saveJooimCod' => 1, 'settings_shop_id' => 1, 'token' => Tools::getAdminTokenLite('AdminModules'));
$before = Configuration::$values;
check($admin->getContent() === 'Invalid request.' && Configuration::$values === $before, 'Stale form rejected without cross-shop writes');
Shop::$scope = Shop::CONTEXT_ALL;
$overview = $admin->getContent();
check(strpos($overview, 'Select a shop to edit its rules.') !== false && Configuration::$values === $before, 'All-shop POST refused without bulk mutations');
check(strpos($overview, 'Shop A') !== false && strpos($overview, 'Shop B') === false && strpos($overview, 'Shop C') === false, 'Overview lists only employee-authorized shops');
Shop::$scope = Shop::CONTEXT_GROUP;
$overview = $admin->getContent();
check(strpos($overview, 'setShopContext=s-1') !== false && strpos($overview, 'Shop C') === false, 'Group overview offers native authorized shop switch');
Shop::$scope = Shop::CONTEXT_SHOP;
Tools::$input = array();

// Native reorder is narrowly allowed; direct add and foreign contexts stay blocked.
$module->context->shop = new Shop(1);
$module->context->cart = new Cart();
$module->context->controller = new OrderController();
$module->context->customer = (object) array('id' => 1);
$copy = new Cart(); $copy->id = 44;
Tools::$input = array('submitReorder' => 1, 'id_order' => 42);
$fee = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('cart' => $copy, 'product' => $fee));
check($fee->available_for_order, 'Owned native reorder may copy original service line');
$copy->items[88] = 0;
$module->removePendingFee($copy);
check(!isset($copy->items[88]), 'Copied reorder fee removed before new checkout quote');
$module->context->controller = new CartController();
$fee = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('cart' => $copy, 'product' => $fee));
check(!$fee->available_for_order, 'Forged reorder parameters cannot authorize CartController direct add');
$module->context->controller = new OrderController();
Tools::$input['id_order'] = 99;
$fee = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('cart' => $copy, 'product' => $fee));
check(!$fee->available_for_order, 'Order not owned by customer cannot authorize copying a fee');
Tools::$input['id_order'] = 42;
$copy->id_shop = 2;
$fee = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('cart' => $copy, 'product' => $fee));
check(!$fee->available_for_order, 'Native reorder cannot copy into another shop');
$copy->id_shop = 1; $copy->id_customer = 2;
$fee = new Product(88);
$module->hookActionCartUpdateQuantityBefore(array('cart' => $copy, 'product' => $fee));
check(!$fee->available_for_order, 'Native reorder cannot copy into another customer cart');
Tools::$input = array();

$line = array('id_product' => 99, 'id_product_attribute' => 1, 'id_customization' => 2,
    'id_address_delivery' => 3, 'cart_quantity' => 2, 'price_with_reduction' => 12.3,
    'price_with_reduction_without_tax' => 10, 'total' => 20, 'total_wt' => 24.6,
    'name' => 'Original name', 'quantity_available' => 100);
$changed = array_replace($line, array('name' => 'New name', 'quantity_available' => 99, 'description_short' => 'Updated'));
check(JooimCodCheckoutSnapshot::lines(array($line)) === JooimCodCheckoutSnapshot::lines(array($changed)), 'Unrelated stock and description changes do not invalidate confirmation');
$changed['cart_quantity'] = 3;
check(JooimCodCheckoutSnapshot::lines(array($line)) !== JooimCodCheckoutSnapshot::lines(array($changed)), 'Quantity change invalidates confirmation');
$changed = array_replace($line, array('price_with_reduction' => 13));
check(JooimCodCheckoutSnapshot::lines(array($line)) !== JooimCodCheckoutSnapshot::lines(array($changed)), 'Unit price change invalidates confirmation');
$second = array_replace($line, array('id_product' => 100));
check(JooimCodCheckoutSnapshot::lines(array($line, $second)) === JooimCodCheckoutSnapshot::lines(array($second, $line)), 'Database row order does not invalidate confirmation');

class JooimCodUpdateContractModule extends Jooim_cash_on_delivery {
    public $response; public $calls = 0;
    protected function downloadGithubJson($url) { ++$this->calls; return $this->response; }
    public function checkUpdate($force = false) { return $this->getLatestGithubReleaseVersion($force); }
    public function updatePanel() { return $this->renderUpdateCheckPanel(); }
}
$updates = (new ReflectionClass('JooimCodUpdateContractModule'))->newInstanceWithoutConstructor();
$updates->name = $module->name; $updates->version = '1.00.00';
$updates->response = array('success' => false, 'http_code' => 404, 'body' => '', 'error' => 'HTTP 404');
$result = $updates->checkUpdate(true);
check($result['status'] === 'unavailable' && $result['version'] === '', 'No public release or private repository represented explicitly');
$panel = $updates->updatePanel();
check(strpos($panel, 'No public release is available yet') !== false && strpos($panel, 'Module is up to date.') === false, '404 never displays false up-to-date status');
check($updates->calls === 1, 'Negative update status is cached');
check(strpos($panel, 'Last checked') !== false && strpos($panel, '/releases/latest') === false, 'Last-checked timestamp and releases overview shown without release');
$updates->response = array('success' => false, 'http_code' => 403, 'body' => '', 'error' => 'HTTP 403');
check($updates->checkUpdate(true)['status'] === 'error', 'API rate-limit or authorization failure stays an error');
$updates->response = array('success' => false, 'http_code' => 0, 'body' => '', 'error' => 'HTTP 0');
check($updates->checkUpdate(true)['status'] === 'error', 'Network failure is not a missing release');
$updates->response = array('success' => true, 'http_code' => 200, 'body' => '{invalid', 'error' => '');
check($updates->checkUpdate(true)['status'] === 'error', 'Invalid JSON is not a valid release');
$updates->response['body'] = json_encode(array('tag_name' => array('invalid')));
check($updates->checkUpdate(true)['status'] === 'error', 'Malformed tag type rejected without warnings');
$updates->response['body'] = json_encode(array('tag_name' => 'v1.3.0'));
$result = $updates->checkUpdate(true);
check($result['version'] === '1.3.0' && $result['status'] === 'ok', 'Valid release version parsed');
check(strpos($updates->updatePanel(), 'A new module version is available.') !== false, 'Newer published version has correct update status');
$updates->response['body'] = json_encode(array('tag_name' => '1.00.00'));
$updates->checkUpdate(true);
check(strpos($updates->updatePanel(), 'Module is up to date.') !== false, 'Matching published version is up to date');
Configuration::$values['JOOIM_COD_GITHUB_CHECKED_AT'] = date('Y-m-d H:i:s', time() - 21601);
$before = $updates->calls;
$updates->checkUpdate();
check($updates->calls === $before + 1, 'Expired update cache refreshes');

// Catalogue keys and template/PHP sources must match for all six languages.
$contexts = array();
foreach (array('jooim_cash_on_delivery.php', 'classes/JooboxMarketing.php', 'classes/RulesAdmin.php') as $file) {
    preg_match_all("/(?:\\\$this->l|JooimCodLanguageCatalog::message)\\('([^']*)'/", file_get_contents(__DIR__.'/../'.$file), $matches);
    foreach ($matches[1] as $text) { $contexts[$text]['jooim_cash_on_delivery'] = true; }
}
foreach (array('views/templates/front/payment.tpl', 'views/templates/hook/footer_attribution.tpl') as $file) {
    preg_match_all("/\{l s='([^']*)'/", file_get_contents(__DIR__.'/../'.$file), $matches);
    foreach ($matches[1] as $text) { $contexts[$text][pathinfo($file, PATHINFO_FILENAME)] = true; }
}
$catalogue = json_decode(file_get_contents(__DIR__.'/../tools/translations.json'), true);
foreach (array_keys(reset($catalogue)) as $iso) {
    $_MODULE = array();
    require __DIR__.'/../translations/'.$iso.'.php';
    $expected = array();
    foreach ($contexts as $text => $sources) {
        foreach (array_keys($sources) as $source) {
            $key = '<{jooim_cash_on_delivery}prestashop>'.$source.'_'.md5($text);
            $expected[$key] = $catalogue[$text][$iso];
        }
    }
    ksort($expected); ksort($_MODULE);
    check($_MODULE === $expected, 'Complete native translation keys and values for '.$iso);
}
check(array_keys($catalogue) === array_keys(array_intersect_key($catalogue, $contexts)), 'Catalogue has no obsolete English sources');
echo "PASS: $count checks (rule calculations and module contract doubles; no live PrestaShop).\n";
