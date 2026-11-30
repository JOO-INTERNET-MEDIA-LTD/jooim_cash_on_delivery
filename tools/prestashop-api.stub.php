<?php
/**
 * Static-analysis declarations for the external PrestaShop 8/9 APIs used here.
 * Not loaded by the module. Deliberately no magic members or blanket ignores.
 * Legacy ObjectModel properties retain native scalar/array unions.
 * Sources: github.com/PrestaShop/PrestaShop tags 8.0.0, 8.2.0, 9.0.0;
 * classes/Cart.php, classes/module/Module.php, classes/PaymentModule.php,
 * classes/Context.php and classes/controller/ModuleFrontController.php.
 * Partial surface only: no database behavior, hooks, or template execution.
 */
namespace {
const _PS_VERSION_ = '9.0.0';
const _DB_NAME_ = '';
const _DB_PREFIX_ = '';
const _COOKIE_KEY_ = '';
function pSQL($string, $htmlOK = false): string {}
class PrestaShopLogger { public static function addLog($message, $severity = 1) {} }
class PrestaShopException extends \Exception {}
class ObjectModel {
    /** @var int */ public $id;
    public function __construct($id = null, $id_lang = null, $id_shop = null) {}
    /** @return bool */ public function add($auto_date = true, $null_values = false) {}
    /** @return bool */ public function update($null_values = false) {}
    public function isAssociatedToShop($id_shop = null): bool {}
}
class Module {
    const MULTISTORE_COMPATIBILITY_YES = 20;
    /** @var string */ public $name, $tab, $version, $author, $displayName, $description;
    /** @var int */ public $id;
    /** @var bool */ public $active, $bootstrap;
    /** @var int */ public $multistoreCompatibility;
    /** @var array */ public $controllers, $ps_versions_compliancy;
    /** @var Context */ protected $context;
    public function __construct() {}
    /** @return bool */ public function install() {}
    /** @return bool */ public function uninstall() {}
    public function registerHook($hook_name, $shop_list = null): bool {}
    public function isRegisteredInHook($hook): bool {}
    public function l($string, $specific = false, $locale = null): string {}
    public static function getPaymentModules(): array {}
    public function displayError($error): string {}
    public function displayConfirmation($string): string {}
    public function display($file, $template, $cache_id = null, $compile_id = null): string {}
}
class PaymentModule extends Module {
    /** @var int */ public $currentOrder;
    public function validateOrder($id_cart, $id_order_state, $amount_paid, $payment_method = 'Unknown', $message = null, $extra_vars = [], $currency_special = null, $dont_touch_amount = false, $secure_key = false, ?Shop $shop = null, ?string $order_reference = null): bool {}
}
class Context {
    public static function getContext(): self {}
    /** @var Shop|null */ public $shop;
    /** @var Cart|null */ public $cart;
    /** @var Customer|null */ public $customer;
    /** @var Currency|null */ public $currency;
    /** @var Language|null */ public $language;
    /** @var Employee|null */ public $employee;
    /** @var Controller|null */ public $controller;
    /** @var Link|null */ public $link;
    /** @var Smarty|null */ public $smarty;
    public function getCurrentLocale(): \PrestaShop\PrestaShop\Core\Localization\Locale {}
}
class Controller { /** @var Context */ public $context; }
class ModuleFrontController extends Controller {
    /** @var Module|null */ public $module;
    /** @var bool */ public $ssl, $auth, $guestAllowed;
    public function initContent() {}
    public function setTemplate($template, $params = [], $locale = null) {}
}
class OrderController extends Controller {}
class AdminController extends Controller { /** @var string */ public static $currentIndex; }
class Employee { public function hasAuthOnShop($id_shop): bool {} }
class Smarty { public function assign($tpl_var, $value = null, $nocache = false) {} }
class Link {
    public function getModuleLink($module, $controller = 'default', array $params = [], $ssl = null, $id_lang = null, $id_shop = null, $relative_protocol = false): string {}
    public function getPageLink($controller, $ssl = null, $id_lang = null, $request = null, $request_url_encode = false, $id_shop = null, $relative_protocol = false): string {}
}
class Cart extends ObjectModel {
    const BOTH = 3;
    const BOTH_WITHOUT_SHIPPING = 4;
    /** @var int */ public $id_shop, $id_customer, $id_address_delivery, $id_address_invoice, $id_carrier, $id_currency;
    /** @var string */ public $secure_key;
    /** @return array */ public function getProducts($refresh = false, $id_product = false, $id_country = null, $fullInfos = true, bool $keepOrderPrices = false) {}
    public function deleteProduct($id_product, $id_product_attribute = 0, $id_customization = 0, $id_address_delivery = 0, bool $preserveGiftsRemoval = true, bool $useOrderPrices = false): bool {}
    public static function resetStaticCache() {}
    public function isVirtualCart(): bool {}
    /** @return bool|array */ public function checkQuantities($returnProductOnFailure = false) {}
    /** @return array */ public function getCartRules($filter = 1, $autoAdd = true, $useOrderPrices = false) {}
    /** @return float */ public function getTotalWeight($products = null) {}
    /** @return float */ public function getPackageShippingCost($id_carrier = null, $use_tax = true, $default_country = null, $product_list = null, $id_zone = null, bool $keepOrderPrices = false) {}
    public function getPackageList($flush = false): array {}
    /** @return float */ public function getOrderTotal($withTaxes = true, $type = 3, $products = null, $id_carrier = null, $use_cache = false, bool $keepOrderPrices = false) {}
    /** @return bool|int */
    public function updateQty($quantity, $id_product, $id_product_attribute = null, $id_customization = false, $operator = 'up', $id_address_delivery = 0, ?Shop $shop = null, $auto_add_cart_rule = true, $skipAvailabilityCheckOutOfStock = false, bool $preserveGiftsRemoval = true, bool $useOrderPrices = false) {}
}
class CartRule extends ObjectModel {
    const FILTER_ACTION_ALL = 1;
    public static function cleanCache() {}
    /** @return string|false|null */ public function checkValidity(Context $context, $alreadyInCart = false, $displayError = true) {}
}
class Cache { public static function clean($pattern) {} }
class Product extends ObjectModel {
    /** @var int */ public $id_shop_default, $id_category_default, $id_tax_rules_group, $out_of_stock;
    /** @var bool|int */ public $active, $is_virtual, $available_for_order, $show_price;
    /** @var array */ public $id_shop_list;
    /** @var array|string */ public $name, $link_rewrite;
    /** @var string */ public $reference, $visibility;
    /** @var float|int */ public $price;
    public function __construct($id_product = null, $full = false, $id_lang = null, $id_shop = null, ?Context $context = null) {}
    public function addToCategories($categories): bool {}
}
class Carrier extends ObjectModel {
    const ALL_CARRIERS = 5;
    /** @var bool|int */ public $active, $deleted;
    /** @var int */ public $id_reference;
    public static function getCarriers($id_lang, $active = false, $delete = false, $id_zone = false, $ids_group = null, $modules_filters = 5): array {}
}
class Currency extends ObjectModel {
    /** @var bool|int */ public $active, $deleted;
    /** @var float|string */ public $conversion_rate;
    /** @var int */ public $precision;
    /** @var string */ public $iso_code;
    public static function getCurrencies($object = false, $active = true, $group_by = false): array {}
}
class Customer extends ObjectModel {
    /** @var string */ public $secure_key;
    public static function customerHasAddress($id_customer, $id_address): bool {}
    public static function getDefaultGroupId($id_customer): int {}
}
class Shop extends ObjectModel {
    const CONTEXT_SHOP = 1;
    /** @var int */ public $id_shop_group;
    /** @var string */ public $name;
    public static function getShops($active = true, $id_shop_group = null, $get_as_list_id = false): array {}
    public static function getContextListShopID($share = false): array {}
    public static function getContext(): int {}
}
class Address extends ObjectModel {
    /** @var string */ public $vat_number;
    /** @var int */ public $id_country;
    public static function getZoneById($id_address): int {}
}
class Order extends ObjectModel {
    /** @var string */ public $module;
    /** @return int|false
     * @phpstan-impure
     */ public static function getIdByCartId($id_cart) {}
    /** @return int|false */ public static function getCartIdStatic($id_order, $id_customer = 0) {}
}
class OrderState extends ObjectModel {
    /** @var bool|int */ public $paid, $deleted, $logable, $send_email, $invoice, $delivery, $shipped, $hidden, $pdf_invoice, $pdf_delivery, $unremovable;
    /** @var string */ public $module_name, $color;
    /** @var array<int,string>|string */ public $name, $template;
    public function save($null_values = false, $auto_date = true): bool {}
    public static function getOrderStates($id_lang): array {}
}
class Zone extends ObjectModel { public static function getZones($active = false): array {} }
class TaxRulesGroup extends ObjectModel { public static function getTaxRulesGroups($only_active = true): array {} }
class Tax { public static function excludeTaxeOption(): bool {} }
class TaxManagerFactory { public static function getManager(Address $address, $type): TaxManagerInterface {} }
interface TaxManagerInterface { /** @return TaxCalculator */ public function getTaxCalculator(); }
class TaxCalculator {
    public function addTaxes($price_te): float {}
    public function removeTaxes($price_ti): float {}
}
class GroupReduction { /** @return float|false */ public static function getValueForProduct($id_product, $id_group) {} }
class Group { public static function getReductionByIdGroup($id_group): float {} }
class Language extends ObjectModel {
    /** @var string|null */ public $iso_code, $locale, $language_code;
    public static function getLanguages($active = true, $id_shop = false, $ids_only = false): array {}
}
class Configuration {
    public static function loadConfiguration() {}
    /** @return mixed */ public static function get($key, $id_lang = null, $id_shop_group = null, $id_shop = null, $default = false) {}
    /** @return mixed */ public static function getGlobalValue($key, $id_lang = null) {}
    public static function hasKey($key, $id_lang = null, $id_shop_group = null, $id_shop = null): bool {}
    public static function updateGlobalValue($key, $values, $html = false): bool {}
}
class Db {
    public static function getInstance($master = true): Db {}
    /** @return mixed
     * @phpstan-impure
     */ public function getValue($sql, $use_cache = true) {}
}
class Validate { public static function isLoadedObject($object): bool {} }
class SpecificPrice extends ObjectModel {
    /** @var int */ public $id_product, $id_shop, $id_shop_group, $id_cart, $id_currency, $id_country, $id_group, $id_customer, $id_product_attribute, $from_quantity, $reduction_tax;
    /** @var float|int|string Native legacy price accepts decimal text before ObjectModel formatting. */ public $price;
    /** @var float|int */ public $reduction;
    /** @var string */ public $reduction_type, $from, $to;
    public static function deleteByIdCart($id_cart, $id_product = false, $id_product_attribute = false): bool {}
    public static function flushCache() {}
}
class StockAvailable {
    /** @return int */ public static function getQuantityAvailableByProduct($id_product = null, $id_product_attribute = null, $id_shop = null) {}
    /** @return int */ public static function outOfStock($id_product, $id_shop = null) {}

    public static function setProductOutOfStock($id_product, $out_of_stock = false, $id_shop = null, $id_product_attribute = 0) {}
    public static function setQuantity($id_product, $id_product_attribute, $quantity, $id_shop = null, $add_movement = true, $params = []) {}
}
class Tools {
    /** @return mixed */ public static function getValue($key, $default_value = false) {}
    public static function isSubmit($submit): bool {}
    public static function getAdminTokenLite($tab, ?Context $context = null): string {}
    public static function getToken($page = true, ?Context $context = null): string {}
    public static function strtolower($str): string {}
    public static function convertPriceFull($amount, ?Currency $currency_from = null, ?Currency $currency_to = null): float {}
    public static function ps_round($value, $precision = 0, $round_mode = null): float {}
    public static function redirect($url, $base_uri = '', $link = null, $headers = null) {}
}
}
namespace PrestaShop\PrestaShop\Core\Payment {
class PaymentOption {
    public function setModuleName($name): self {}
    public function setCallToActionText($text): self {}
    public function setAction($action): self {}
    public function setInputs($inputs): self {}
    public function setAdditionalInformation($information): self {}
}
}
namespace PrestaShop\PrestaShop\Core\Localization {
class Locale { public function formatPrice($number, $currencyCode): string {} }
}
