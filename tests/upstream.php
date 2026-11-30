<?php
/**
 * Native-source compatibility checks, NOT a complete PrestaShop/MySQL integration.
 *
 * Cache the official tagged classes/Cart.php, classes/Translate.php and
 * controllers/front/OrderController.php under .local/upstream/<version>/ first.
 * The cache is ignored and never included in a module installation ZIP.
 * Sources: https://raw.githubusercontent.com/PrestaShop/PrestaShop/<version>/
 *
 * Runs exact native Cart::duplicate(), the exact updateQty preflight up to its
 * persistence boundary, and the complete native Translate class. Database,
 * object persistence, product inventory and the rest of PrestaShop are doubles.
 * No checkout/order/invoice/database integration success is implied.
 */
error_reporting(E_ALL);
set_error_handler(function ($severity, $message, $file, $line) {
    // Tagged PS8 uses implicit nullable parameters, deprecated by the host PHP8.4.
    if ($severity === E_DEPRECATED && strpos($message, 'Implicitly marking parameter $shop as nullable') !== false) { return true; }
    throw new ErrorException($message, 0, $severity, $file, $line);
});
$versions = array('8.0.0', '8.2.0', '9.0.0', '9.1.5', '9.2.0');
if (!isset($argv[1])) {
    foreach ($versions as $version) {
        passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__).' '.escapeshellarg($version), $exitCode);
        if ($exitCode !== 0) { exit($exitCode); }
    }
    exit(0);
}
$version = $argv[1];
if (!in_array($version, $versions, true)) { throw new InvalidArgumentException('Unsupported tagged version.'); }
$hashes = array(
    '8.0.0' => array('5b6920630094aa5ada16980722d884fe7e56d764a44916a89730cb40204aa412', 'bd58ada23a48d1beb1db3f8e4fafe9f0b9b384620f9d13584aa6f9bc88c2518d', 'f75eebd1e137c23cf4c2074379a3980770994f6a98c3401466f3dcd8799cde6a'),
    '8.2.0' => array('b04833f1e44872c94938bc66429aa2a02c88b6732ee8eb82981d0e75d0a879b2', 'bd58ada23a48d1beb1db3f8e4fafe9f0b9b384620f9d13584aa6f9bc88c2518d', '8025a0b9f24000144eb5fd8faf28e1d9cf3aeb359f47390683df06a8a63fe3e3'),
    '9.0.0' => array('803dd0faea55304304da170d68ac1331e02ded92c6f3d20aa19570457b2e6518', 'a541a428bcf3c6021d7b5f3a7efdade0df4303a7ebedbaf03a34f28dbcb2d928', '5a813cd6e389715b88e3fabbb7e0762c5206bfbae5453788a50a2d72c4702627'),
    '9.1.5' => array('558a9c7b84f56c0b1a182a31dd141e6fb75f31f6b38248505d4968d416dff843', '4b4711184930f537abe362a96d2def4b248cf94132d29f0f279d7a7096c0b40e', 'f62923efbbe548ba3a39bb5bea1d9dee980bd03e9a52f517756e4d3d9eb75fd0'),
    '9.2.0' => array('7707665c97b12a8d0938f7a92aba2698ae3bb5fa16e3d406825234db4a8af849', '4b4711184930f537abe362a96d2def4b248cf94132d29f0f279d7a7096c0b40e', '3f0673188fddf0fac671525437ce07e981de36230a62d5f58d88b09ab1c8d29e'),
);
$root = dirname(__DIR__);
$cache = $root.'/.local/upstream/'.$version.'/';
$sourceFiles = array('classes/Cart.php', 'classes/Translate.php', 'controllers/front/OrderController.php');
foreach ($sourceFiles as $index => $file) {
    if (!is_file($cache.$file) || hash_file('sha256', $cache.$file) !== $hashes[$version][$index]) {
        throw new RuntimeException('Missing or unexpected official source cache: '.$cache.$file);
    }
}
$checks = 0;
function upstreamCheck($condition, $message) {
    global $checks;
    ++$checks;
    if (!$condition) { throw new RuntimeException($message); }
}
/** Extract the original method without rewriting its statements. */
function upstreamMethod($source, $name) {
    if (!preg_match('/public function '.preg_quote($name, '/').'\s*\(/', $source, $match, PREG_OFFSET_CAPTURE)) {
        throw new RuntimeException('Native method missing: '.$name);
    }
    $tail = substr($source, $match[0][1]);
    $method = ''; $depth = 0; $opened = false;
    foreach (token_get_all('<?php '.$tail) as $token) {
        if (is_array($token) && $token[0] === T_OPEN_TAG) { continue; }
        $text = is_array($token) ? $token[1] : $token;
        $method .= $text;
        if ($token === '{') { ++$depth; $opened = true; }
        if ($token === '}' && --$depth === 0 && $opened) { return $method; }
    }
    throw new RuntimeException('Unbalanced native method: '.$name);
}
define('_PS_VERSION_', $version);
define('_DB_PREFIX_', 'test_');
define('_DB_NAME_', 'upstream_test');
define('_PS_USE_SQL_SLAVE_', false);
define('_PS_MODULE_DIR_', dirname($root).'/');
define('_PS_THEME_DIR_', $root.'/.local/nonexistent-theme/');
define('_THEME_NAME_', 'classic');
class Context {
    public static $instance;
    public static function getContext() { return self::$instance; }
}
class ModuleCore {}
class PaymentModule extends ModuleCore { public $context; }
class OrderController {}
class CartController {}
class Shop { public $id; public function __construct($id) { $this->id = $id; } }
class Customer {
    public $id = 7; public $secure_key = 'non-secret-test-value';
    public static function customerHasAddress($customer, $address) { return true; }
}
class Address { public static function getFirstCustomerAddressId($customer) { return 2; } }
class Validate { public static function isLoadedObject($object) { return !empty($object->id); } }
class Configuration {
    public static function get($key, $lang = null, $group = null, $shop = null) { return $key === 'PS_LANG_DEFAULT' ? 1 : false; }
    public static function isCatalogMode() { return false; }
}
class Tools {
    public static $input = array();
    public static function isSubmit($name) { return isset(self::$input[$name]); }
    public static function getValue($name, $default = false) { return self::$input[$name] ?? $default; }
}
class Order {
    public static function getCartIdStatic($id, $customer) { return $id === 501 && $customer === 7 ? 100 : false; }
    public static function getIdByCartId($id) { return $id === 100 ? 501 : false; }
}
class Product {
    public $id; public $reference; public $available_for_order = true; public $minimal_quantity = 1;
    public function __construct($id, $full = false, $lang = null, $shop = null) {
        $this->id = $id;
        $this->reference = $id === 88 ? 'JOOIM-COD-SERVICE' : 'ORDINARY';
        $this->available_for_order = $id !== 88;
    }
}
class Hook {
    public static $module;
    public static function exec($name, $params) {
        if ($name === 'actionCartUpdateQuantityBefore' && self::$module) { self::$module->hookActionCartUpdateQuantityBefore($params); }
    }
}
class SpecificPrice { public static function deleteByIdCart($cart, $product, $attribute) {} public static function flushCache() {} }
class Db {
    public static function getInstance($slave = false) { return new self(); }
    public function executeS($sql) {
        if (strpos($sql, 'SELECT * FROM `test_cart_product`') === 0) {
            return array_map(function ($id) {
                return array('id_product' => $id, 'id_product_attribute' => 0, 'id_customization' => 0, 'quantity' => 1, 'id_address_delivery' => 2);
            }, array(99, 88));
        }
        return array();
    }
    public function getValue($sql) { return strpos($sql, 'configuration`') !== false ? false : 0; }
    public function execute($sql) { return true; }
}
class Language { public static function getIsoByLocale($locale) { return strtolower($locale); } }
$nativeCart = file_get_contents($cache.'classes/Cart.php');
$duplicate = upstreamMethod($nativeCart, 'duplicate');
$updateQty = upstreamMethod($nativeCart, 'updateQty');
$productCacheReset = strpos($nativeCart, 'public function resetProductRelatedStaticCache(') !== false
    ? upstreamMethod($nativeCart, 'resetProductRelatedStaticCache') : '';
$boundary = strpos($updateQty, '/* Check if the product is already in the cart */');
upstreamCheck($boundary !== false, 'Native updateQty persistence boundary exists');
$updatePreflight = substr($updateQty, 0, $boundary)
    .'$this->items[$id_product] = $quantity; return true; }';
$infrastructure = <<<'PHP'
class Cart {
    public $id; public $id_customer = 7; public $id_shop = 1; public $id_shop_group = 1;
    public $id_address_delivery = 2; public $id_address_invoice = 3; public $secure_key;
    public $items = array(); protected static $_customer; protected static $_nbProducts = array();
    protected static $_totalWeight = array(); private static $nextId = 200;
    protected $_products = null; protected $_products_with_separated_gifts = null;
    public function __construct($id = null) { $this->id = $id; self::$_customer = Context::getContext()->customer; }
    public function add() { $this->id = ++self::$nextId; return true; }
    public function save() { return $this->id ? true : $this->add(); }
    public function duplicateObject() { $copy = clone $this; $copy->id = null; $copy->add(); return $copy; }
    public function getProducts($refresh = false) {
        return array_map(function ($id) { return array('id_product' => $id, 'reference' => $id === 88 ? 'JOOIM-COD-SERVICE' : 'ORDINARY'); }, array_keys($this->items));
    }
    public function deleteProduct($product, $attribute) { unset($this->items[$product]); return true; }
    public static function resetStaticCache() {}
PHP;
eval($infrastructure.$duplicate.$updatePreflight.$productCacheReset.'}');
require_once $root.'/jooim_cash_on_delivery.php';
class UpstreamTestModule extends Jooim_cash_on_delivery {
    public function productMap($shopId = null) { return array(0 => 88); }
}
$module = (new ReflectionClass('UpstreamTestModule'))->newInstanceWithoutConstructor();
$context = (object) array('customer' => new Customer(), 'shop' => new Shop(1), 'controller' => new OrderController());
Context::$instance = $context;
$context->cart = new Cart(50);
$module->context = $context;
Hook::$module = $module;
Tools::$input = array('submitReorder' => 1, 'id_order' => 501);
$source = new Cart(100);
$result = $source->duplicate();
upstreamCheck((bool) $result['success'], 'Actual native duplicate succeeds with an owned historic COD fee');
upstreamCheck(isset($result['cart']->items[99], $result['cart']->items[88]), 'Native duplicate copies normal and fee lines through native availability preflight');
upstreamCheck($module->removePendingFee($result['cart'], true), 'Copied cart cleanup succeeds');
upstreamCheck(isset($result['cart']->items[99]) && !isset($result['cart']->items[88]), 'Next checkout removes historic fee while retaining normal products');
$context->controller = new CartController();
upstreamCheck($context->cart->updateQty(1, 88) === false, 'Direct cart add stays blocked even with spoofed reorder parameters');
$context->controller = new OrderController();
upstreamCheck($context->cart->updateQty(1, 88) === false, 'Reorder route cannot add a fee to the existing context cart');
$foreign = new Cart(300); $foreign->id_customer = 8;
upstreamCheck($foreign->updateQty(1, 88) === false, 'Foreign customer target cannot copy a fee');
$foreign->id_customer = 7; $foreign->id_shop = 2;
upstreamCheck($foreign->updateQty(1, 88) === false, 'Foreign shop target cannot copy a fee');
$foreign->id_shop = 1;
Tools::$input['id_order'] = 999;
upstreamCheck($foreign->updateQty(1, 88) === false, 'Unowned source order cannot authorize a fee copy');
Hook::$module = null;
upstreamCheck($context->cart->updateQty(1, 88) === false, 'Stored unavailable fee remains unorderable with module disabled or uninstalled');
upstreamCheck($context->cart->updateQty(1, 99) === true, 'Normal product remains orderable without the module hook');
Hook::$module = $module;
$sourceOrderController = file_get_contents($cache.'controllers/front/OrderController.php');
upstreamCheck(strpos($sourceOrderController, "!\$duplication['success']") !== false, 'Tagged native reorder controller rejects failed duplication');

// Native translations use their real include_once/global/static-cache mechanism.
require_once $cache.'classes/Translate.php';
class Translate extends TranslateCore {}
$messages = array();
foreach (array('jooim_cash_on_delivery.php', 'classes/JooboxMarketing.php', 'classes/RulesAdmin.php') as $file) {
    preg_match_all("/\\\$this->l\\('([^']*)'/", file_get_contents($root.'/'.$file), $matches);
    foreach ($matches[1] as $message) { $messages['jooim_cash_on_delivery'][$message] = true; }
}
foreach (array('views/templates/front/payment.tpl', 'views/templates/hook/footer_attribution.tpl') as $file) {
    preg_match_all("/\{l s='([^']*)'/", file_get_contents($root.'/'.$file), $matches);
    foreach ($matches[1] as $message) { $messages[pathinfo($file, PATHINFO_FILENAME)][$message] = true; }
}
foreach (glob($root.'/translations/*.php') as $path) {
    $iso = basename($path, '.php');
    if ($iso === 'index') { continue; }
    $context->language = (object) array('iso_code' => $iso);
    $actual = array();
    foreach ($messages as $sourceName => $sources) {
        foreach (array_keys($sources) as $message) {
            $actual[$sourceName][$message] = Translate::getModuleTranslation('jooim_cash_on_delivery', $message, $sourceName, null, false, $iso, false, false);
        }
    }
    $previous = $GLOBALS['_MODULE'] ?? null;
    include $path;
    $expected = $GLOBALS['_MODULE'];
    $GLOBALS['_MODULE'] = $previous;
    foreach ($messages as $sourceName => $sources) {
        foreach (array_keys($sources) as $message) {
            $key = '<{jooim_cash_on_delivery}prestashop>'.$sourceName.'_'.md5($message);
            upstreamCheck(isset($expected[$key]) && $actual[$sourceName][$message] === stripslashes($expected[$key]), 'Native translation lookup for '.$iso.': '.$message);
        }
    }
}
echo 'PASS: '.$checks.' native-source checks for PrestaShop '.$version.' (exact duplicate, native availability preflight and Translate; infrastructure doubles, no live DB).'.PHP_EOL;
