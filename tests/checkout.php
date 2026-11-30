<?php
/** Actual payment-controller control flow with infrastructure doubles, not live PrestaShop/MySQL. */
require __DIR__.'/run.php';
require_once __DIR__.'/../controllers/front/payment.php';
if (!defined('_COOKIE_KEY_')) { define('_COOKIE_KEY_', hash('sha256', __FILE__.'local-controller-test')); }

class JooimCodCheckoutCart extends Cart
{
    public $secure_key;
    public $quantitiesAvailable = true;
    public $quantity = 1;
    public $totalChangesAfterFee = false;

    public function checkQuantities() { return $this->quantitiesAvailable; }
    public function getProducts($refresh = false)
    {
        $products = parent::getProducts($refresh);
        foreach ($products as &$product) {
            $product['cart_quantity'] = $product['id_product'] === 99 ? $this->quantity : 1;
            $product['total'] = $this->items[$product['id_product']];
            $product['total_wt'] = $product['total'];
        }
        return $products;
    }
    public function getOrderTotal($tax, $type, $products = null)
    {
        return parent::getOrderTotal($tax, $type, $products)
            + ($type===Cart::BOTH && $this->totalChangesAfterFee && isset($this->items[88]) ? 1 : 0);
    }
}

class JooimCodCheckoutModule extends Jooim_cash_on_delivery
{
    public $validationCalls = 0;
    public $validatedTotal;
    public $validatedState;
    public $failValidation = false;
    public $createBeforeFailure = false;

    public function validateOrder(...$arguments)
    {
        ++$this->validationCalls;
        $this->validatedTotal = $arguments[2];
        $this->validatedState = $arguments[1];
        if ($this->createBeforeFailure) { Order::$ordered = true; }
        if ($this->failValidation) { throw new RuntimeException('Controlled validation failure.'); }
        Order::$ordered = true;
        $this->currentOrder = 42;
    }
}

#[AllowDynamicProperties]
class JooimCodCheckoutController extends Jooim_cash_on_deliveryPaymentModuleFrontController {}

#[AllowDynamicProperties]
class JooimCodCheckoutContext {
    public function getCurrentLocale() { return new class { public function formatPrice($amount,$iso) { return number_format($amount,2,'.','').' '.$iso; } }; }
}

function checkoutFixture()
{
    Order::$ordered = false;
    Db::$locked = true;
    Tax::$excluded = true;
    Group::$reduction = 0;
    Customer::$owns = true;
    OrderState::$forcePaid = false;
    Carrier::$shops = Currency::$shops = array(1, 2, 3);
    Module::$payments = array(array('name' => 'jooim_cash_on_delivery'));
    Shop::$feature = true;
    Shop::$scope = Shop::CONTEXT_SHOP;
    Configuration::$values = array('PS_CURRENCY_DEFAULT' => 1, 'PS_TAX_ADDRESS_TYPE' => 'id_address_delivery');
    Configuration::$shops = Configuration::$groups = array();
    SpecificPrice::$prices = array();
    JooimCodShopSettings::write('JOOIM_COD_RULES', array(array(
        'carrier' => 7, 'zone' => 2, 'currencies' => array(1), 'active' => 1,
        'type' => 'fixed', 'fee' => 4, 'minimum' => 20, 'maximum' => 200,
        'free_from' => 100, 'state' => 12, 'tax_group' => 5, 'tax_included' => 1,
    )), 1);
    JooimCodShopSettings::write('JOOIM_COD_PRODUCTS', array(5 => 88), 1);
    $cart = new JooimCodCheckoutCart();
    $cart->secure_key = hash('sha256', __FILE__.'customer-test-key');
    $context = new JooimCodCheckoutContext();
    foreach (array(
        'cart' => $cart, 'shop' => new Shop(1), 'currency' => new Currency(1),
        'customer' => (object) array('id' => 1, 'secure_key' => $cart->secure_key),
        'link' => new class {
            public function getPageLink($controller, $ssl = null, $language = null, $params = array()) { return $controller; }
            public function getModuleLink(...$arguments) { return 'module/payment'; }
        },
        'smarty' => new class { public $values=array();public function assign($values) { $this->values=$values; } },
    ) as $key=>$value) { $context->$key=$value; }
    $module = (new ReflectionClass('JooimCodCheckoutModule'))->newInstanceWithoutConstructor();
    $module->name = 'jooim_cash_on_delivery';
    $module->id = 9;
    $module->active = true;
    $module->displayName = 'Cash on delivery';
    $module->context = $context;
    $controller = new JooimCodCheckoutController();
    $controller->context = $context;
    $controller->module = $module;
    $context->controller = $controller;
    refreshCheckoutInputs($controller,$context);
    $_SERVER['REQUEST_METHOD'] = 'POST';
    return array($controller, $module, $cart, $context);
}

function refreshCheckoutInputs($controller,$context) {
    $options=$controller->module->hookPaymentOptions(array('cart'=>$context->cart));
    if(!$options){throw new RuntimeException('Expected available COD option');}
    Tools::$input=array_column($options[0]->getInputs(),'value','name');
}

function checkoutRedirect($controller)
{
    try { $controller->postProcess(); }
    catch (JooimCodTestRedirect $redirect) { return $redirect->getMessage(); }
    throw new RuntimeException('Expected a checkout redirect.');
}

$initialCount = $count;
list($controller, $module, $cart) = checkoutFixture();
check(checkoutRedirect($controller) === 'order-confirmation'
    && $module->validationCalls === 1 && Order::$ordered && isset($cart->items[88])
    && abs($module->validatedTotal - 34) < 0.000001, 'Actual controller creates one order with the native fee included');
check(checkoutRedirect($controller) === 'order' && $module->validationCalls === 1
    && isset($cart->items[88]), 'Actual controller rejects replay and preserves ordered fee');

$rejections = array(
    'Missing CSRF' => function () { unset(Tools::$input['cod_token']); },
    'Incorrect CSRF' => function () { Tools::$input['cod_token'] = hash('sha256', 'incorrect-csrf-test'); },
    'Array CSRF' => function () { Tools::$input['cod_token'] = array(); },
    'GET confirmation' => function () { $_SERVER['REQUEST_METHOD'] = 'GET'; },
    'Foreign customer' => function ($cart, $context) { $context->customer->id = 2; },
    'Foreign customer key' => function ($cart) { $cart->secure_key = hash('sha256', 'different-test-customer'); },
    'Foreign cart shop' => function ($cart) { $cart->id_shop = 2; },
    'Changed product quantity' => function ($cart) { $cart->quantity = 2; },
    'Changed cart amount' => function ($cart) { $cart->items[99] = 31; },
    'Busy cart lock' => function () { Db::$locked = false; },
    'Forged signature' => function () { Tools::$input['quote_signature'] = hash('sha256', 'forged-signature-test'); },
    'Array signature' => function () { Tools::$input['quote_signature'] = array(); },
    'Missing signature' => function () { unset(Tools::$input['quote_signature']); },
    'Unavailable product stock' => function ($cart) { $cart->quantitiesAvailable = false; },
    'Changed shipping total after fee insertion' => function ($cart) { $cart->totalChangesAfterFee = true; },
);
foreach ($rejections as $label => $mutate) {
    list($controller, $module, $cart, $context) = checkoutFixture();
    $mutate($cart, $context);
    check(checkoutRedirect($controller) === 'order' && $module->validationCalls === 0
        && !Order::$ordered && !isset($cart->items[88]) && empty(SpecificPrice::$prices[$cart->id]),
        'Actual controller safely rejects: '.$label);
}

list($controller, $module, $cart) = checkoutFixture();
$module->failValidation = true;
check(checkoutRedirect($controller) === 'order' && $module->validationCalls === 1
    && !Order::$ordered && !isset($cart->items[88]) && empty(SpecificPrice::$prices[$cart->id]),
    'Actual controller cleans native fee and its specific price when validation fails before order creation');

list($controller, $module, $cart) = checkoutFixture();
$module->failValidation = $module->createBeforeFailure = true;
check(checkoutRedirect($controller) === 'order' && $module->validationCalls === 1
    && Order::$ordered && isset($cart->items[88], SpecificPrice::$prices[$cart->id][88]),
    'Actual controller preserves fee when validation throws after an order was already created');

echo 'PASS: '.($count - $initialCount).' actual checkout-controller checks (infrastructure doubles; no live PrestaShop/MySQL).'.PHP_EOL;
