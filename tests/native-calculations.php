<?php
/** Exact tagged native total/coupon calculation; DB, row pricing and shipping are synthetic. */
error_reporting(E_ALL);
set_error_handler(function($severity,$message,$file,$line) { throw new ErrorException($message,0,$severity,$file,$line); });
if (!isset($argv[1])) {
    foreach (array('8.0.0','9.0.0') as $version) {
        passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg(__FILE__).' '.$version,$code);
        if ($code) { exit($code); }
    }
    exit;
}
$version=$argv[1];$root=dirname(__DIR__);$cache=$root.'/.local/upstream/'.$version.'/';
$hashes=json_decode(file_get_contents(__DIR__.'/native-calculation-hashes.json'),true);
if (!isset($hashes[$version])) { throw new RuntimeException('Unknown native version'); }
foreach ($hashes[$version] as $file=>$hash) {
    if (!is_file($cache.$file)||hash_file('sha256',$cache.$file)!==$hash) { throw new RuntimeException('Unexpected official source: '.$file); }
}
define('_PS_VERSION_',$version);
class Shop {}
class Tax { public static function excludeTaxeOption() { return false; } }
class Context { public static function getContext() { return new self(); } public function getComputingPrecision() { return 6; } }
class Configuration { public static function get($key) { return $key==='PS_TAX'; } }
class Tools {
    public static function ps_round($value,$precision) { return round($value,$precision); }
    public static function convertPrice($value,$currency) { return $value*$currency->conversion_rate; }
}
class Currency {
    public $id;public $precision=2;public $conversion_rate;
    public function __construct($id) { $this->id=$id;$this->conversion_rate=$id===2?25:1; }
    public static function getCurrencyInstance($id) { return new self($id); }
}
#[AllowDynamicProperties]
class CartRule {
    const FILTER_ACTION_ALL=1,FILTER_ACTION_SHIPPING=2,FILTER_ACTION_REDUCTION=3,FILTER_ACTION_GIFT=4;
    public $id=1,$free_shipping=0,$gift_product=0,$gift_product_attribute=0,$reduction_percent=0,$reduction_amount=0,$reduction_product=0,$reduction_exclude_special=0,$reduction_tax=1,$reduction_currency=1;
    public $selected=array();
    public static function isFeatureActive() { return true; }
    public function checkProductRestrictionsFromCart($cart,$returnIds) { return $this->selected; }
}
class Cache { public static function clean($pattern) {} }
eval('namespace PrestaShop\\PrestaShop\\Adapter; class Tools { public function round($value,$precision) { return round($value,$precision); } }');
foreach (array('AmountImmutable','CartRowCollection','CartRuleCollection','Fees','CartRuleData','CartRow','CartRuleCalculator','Calculator') as $class) { require $cache.'src/Core/Cart/'.$class.'.php'; }
class NativeTestRow extends PrestaShop\PrestaShop\Core\Cart\CartRow {
    public function __construct($data) { $this->rowData=$data;$this->precision=6;$this->roundType=self::ROUND_MODE_LINE; }
    protected function getProductPrice(CartCore $cart,$data) { return new PrestaShop\PrestaShop\Core\Cart\AmountImmutable($data['incl'],$data['excl']); }
}
function nativeMethod($source,$name) {
    preg_match('/(?:public|protected) function '.preg_quote($name,'/').'\s*\(/',$source,$match,PREG_OFFSET_CAPTURE);
    if (!$match) { throw new RuntimeException('Missing native method'); }
    $method='';$depth=0;$opened=false;
    foreach (token_get_all('<?php '.substr($source,$match[0][1])) as $token) {
        if (is_array($token)&&$token[0]===T_OPEN_TAG) { continue; }
        $method.=is_array($token)?$token[1]:$token;
        if ($token==='{') { ++$depth;$opened=true; }
        if ($token==='}'&&--$depth===0&&$opened) { return $method; }
    }
    throw new RuntimeException('Unbalanced source');
}
$methods=nativeMethod(file_get_contents($cache.'classes/Cart.php'),'getOrderTotal').nativeMethod(file_get_contents($cache.'classes/Cart.php'),'getTotalCalculationCartRules');
eval('class CartCore {
    public function __construct() {}
    const ONLY_PRODUCTS=1,ONLY_DISCOUNTS=2,BOTH=3,BOTH_WITHOUT_SHIPPING=4,ONLY_SHIPPING=5,ONLY_WRAPPING=6,ONLY_PHYSICAL_PRODUCTS_WITHOUT_SHIPPING=7,ONLY_PRODUCTS_WITHOUT_SHIPPING=8;
    public $id=10,$id_currency=1,$gift=1,$shipping=8,$wrapping=4;
    public $products=array(),$rules=array();
    public function getProducts($refresh=false,$id_product=false,$id_country=null,$fullInfos=true,bool $keepOrderPrices=false) { return $this->products; }
    public function getCartRules($filter=1,$autoAdd=true,$useOrderPrices=false) { return array_values(array_filter($this->rules,function($row)use($filter) { $r=$row["obj"];return $filter===3?($r->reduction_percent||$r->reduction_amount):($filter===4?$r->gift_product:true); })); }
    public function isVirtualCart() { return false; }
    public function getTotalShippingCost($list,$tax) { return $this->shipping; }
    public function getGiftWrappingPrice($tax) { return $this->wrapping; }
    public function newCalculator($products,$rules,$carrier,$precision,$keep=false) {
        $c=new PrestaShop\\PrestaShop\\Core\\Cart\\Calculator($this,$carrier,$precision);
        foreach($products as $p){$c->addCartRow(new NativeTestRow($p));}
        foreach($rules as $r){$c->addCartRule(new PrestaShop\\PrestaShop\\Core\\Cart\\CartRuleData($r));}
        return $c;
    }
'.$methods.'} class Cart extends CartCore {}');
require $root.'/classes/OfferCart.php';
function row($id,$incl,$excl=null) { return array('id_product'=>$id,'id_product_attribute'=>0,'id_customization'=>0,'cart_quantity'=>1,'product_quantity'=>1,'reduction_applies'=>false,'incl'=>$incl,'excl'=>$excl??$incl); }
function coupon($values) { $r=new CartRule();foreach($values as $k=>$v){$r->$k=$v;}return array('id_cart_rule'=>$r->id,'free_shipping'=>$r->free_shipping,'obj'=>$r); }
$checks=0;
function equalTotal($actual,$expected,$message) { global $checks;++$checks;if(abs($actual-$expected)>0.00001){throw new RuntimeException($message.': '.$actual.' expected '.$expected);} }
$cases=array(
    array(array('reduction_percent'=>25),array(row(1,20)),15),
    array(array('reduction_amount'=>5),array(row(1,20)),15),
    array(array('reduction_amount'=>99),array(row(1,20)),0),
    array(array('free_shipping'=>1),array(row(1,20)),20),
    array(array('gift_product'=>2),array(row(1,20),row(2,5)),20),
    array(array('reduction_percent'=>50,'reduction_product'=>1),array(row(1,20),row(2,10)),20),
    array(array('reduction_percent'=>50,'reduction_product'=>-1),array(row(1,20),row(2,10)),25),
    array(array('reduction_percent'=>50,'reduction_product'=>-2,'selected'=>array('1-0')),array(row(1,20),row(2,10)),20),
    array(array('reduction_amount'=>10,'reduction_tax'=>0),array(row(1,24,20)),12),
    array(array('reduction_amount'=>12,'reduction_tax'=>1),array(row(1,24,20),row(2,12,10)),24),
);
foreach($cases as $case) {
    $cart=new Cart();$cart->products=$case[1];$cart->rules=array(coupon($case[0]));
    $cart->products[]=row(88,4);$original=$cart->products;
    $view=new JooimCodOfferCart($cart,$case[1],$cart->rules);
    equalTotal($view->getOrderTotal(true,Cart::BOTH_WITHOUT_SHIPPING),$case[2],'Discounted goods exclude COD, shipping and wrapping');
    equalTotal(count($cart->products),count($original),'Real cart remains unchanged');
}
$cart=new Cart();$cart->products=array(row(1,30),row(88,4));$cart->rules=array(coupon(array('reduction_percent'=>10)));
$view=new JooimCodOfferCart($cart,array(row(1,30)),$cart->rules);
equalTotal($view->getOrderTotal(true,Cart::BOTH_WITHOUT_SHIPPING),27,'Percentage eligibility baseline');
equalTotal($view->getOrderTotal(true,Cart::BOTH),39,'Full baseline includes shipping and wrapping');
equalTotal($cart->getOrderTotal(true,Cart::BOTH),42.6,'Native final amount discounts eligible fee too');
$cart->rules=array(coupon(array('reduction_amount'=>5)),coupon(array('id'=>2,'reduction_percent'=>10)));
$view=new JooimCodOfferCart($cart,array(row(1,30)),$cart->rules);
equalTotal($view->getOrderTotal(true,Cart::BOTH_WITHOUT_SHIPPING),22.5,'Stacked native coupons');
$cart->id_currency=2;$cart->products=array(row(1,500));$cart->rules=array(coupon(array('reduction_amount'=>5,'reduction_currency'=>1)));
$view=new JooimCodOfferCart($cart,$cart->products,$cart->rules);
equalTotal($view->getOrderTotal(true,Cart::BOTH_WITHOUT_SHIPPING),375,'Native coupon currency conversion');
foreach(array('add','update','delete') as $method){try{$view->$method();throw new RuntimeException('Write allowed');}catch(RuntimeException $e){if($e->getMessage()!=='Read-only COD quote.'){throw $e;}++$checks;}}
echo 'PASS: '.$checks.' exact native coupon/total checks on PrestaShop '.$version.' (synthetic persistence/pricing/shipping).'.PHP_EOL;
