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
#[AllowDynamicProperties] class PaymentModule { public function l($text) { return $text; } }
class Module { public static $payments = array(array('name' => 'jooim_cash_on_delivery')); public static function getPaymentModules() { return self::$payments; } }
class ModuleFrontController {}
class PrestaShopException extends Exception {}
class Configuration {
    public static $values = array('PS_CURRENCY_DEFAULT' => 1, 'PS_TAX_ADDRESS_TYPE' => 'id_address_delivery');
    public static function get($key) { return self::$values[$key] ?? false; }
}
class Validate { public static function isLoadedObject($object) { return !empty($object->id); } }
class Order { public static $ordered = false; public static function getIdByCartId($id) { return self::$ordered ? 42 : 0; } }
class Customer {
    public static $owns = true;
    public static function customerHasAddress($customer, $address) { return self::$owns; }
    public static function getDefaultGroupId($id) { return 1; }
}
class Carrier {
    public $id; public $id_reference = 7; public $active = true; public $deleted = false;
    public function __construct($id) { $this->id = $id; }
}
class Currency {
    public $id; public $conversion_rate; public $precision = 2;
    public function __construct($id) { $this->id = $id; $this->conversion_rate = $id === 3 ? 25 : 1; }
}
class Address { public $id; public function __construct($id) { $this->id = $id; } public static function getZoneById($id) { return 2; } }
class OrderState {
    public $id; public $paid; public $deleted = false; public static $forcePaid = false;
    public function __construct($id) { $this->id = $id; $this->paid = self::$forcePaid; }
}
class Product {
    public $id; public $available_for_order = true; public $active = true; public $is_virtual = true; public $id_tax_rules_group = 5;
    public function __construct($id) { $this->id = $id; }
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
class Tools { public static function convertPriceFull($amount, $from, $to) { return $amount * $to->conversion_rate / $from->conversion_rate; } }
class Db {
    public static $locked = true; public static $instance;
    public static function getInstance() { return self::$instance ?: (self::$instance = new self()); }
    public function getValue($sql) { return self::$locked ? 1 : 0; }
}
function pSQL($value) { return $value; }
#[AllowDynamicProperties] class SpecificPrice {
    public static $prices = array();
    public function add() { self::$prices[$this->id_cart][$this->id_product] = $this->price; return true; }
    public static function deleteByIdCart($cart, $product, $attribute) { unset(self::$prices[$cart][$product]); }
    public static function flushCache() {}
}
class Cart {
    const BOTH = 3;
    public $id = 10; public $id_customer = 1; public $id_address_delivery = 2; public $id_address_invoice = 3;
    public $id_shop = 1; public $id_currency = 1; public $id_carrier = 11;
    public $discounts = array(); public $packages = 1; public $virtual = false; public $items = array(99 => 30);
    public function getCartRules() { return $this->discounts; }
    public function isVirtualCart() { return $this->virtual; }
    public function getPackageList() { return array(array_fill(0, $this->packages, array())); }
    public function getOrderTotal($tax, $type) { return array_sum($this->items); }
    public function deleteProduct($product, $attribute) { unset($this->items[$product]); }
    public function updateQty($qty, $product, $attribute, $custom, $operator, $address) {
        $this->items[$product] = SpecificPrice::$prices[$this->id][$product]; return true;
    }
    public static function resetStaticCache() {}
}
require_once __DIR__.'/../jooim_cash_on_delivery.php';
$module = (new ReflectionClass('Jooim_cash_on_delivery'))->newInstanceWithoutConstructor();
$module->name = 'jooim_cash_on_delivery';
$module->active = true;
$module->context = (object) array('shop' => (object) array('id' => 1));
Configuration::$values['JOOIM_COD_RULES'] = json_encode(array($rule));
Configuration::$values['JOOIM_COD_PRODUCTS'] = json_encode(array(5 => 88));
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
Configuration::$values['JOOIM_COD_RULES'] = json_encode(array($exclusive));
near($module->quote($cart)['fee_incl'], 123, 'Exclusive input adds taxes after currency conversion');
Tax::$excluded = true;
near($module->quote($cart)['fee_incl'], 100, 'Tax exemption');
Tax::$excluded = false;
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
echo "PASS: $count checks (rule calculations and module contract doubles; no live PrestaShop).\n";
