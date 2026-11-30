<?php
require __DIR__.'/checkout.php';
$initialCount=$count;
function resetServiceStock(){StockAvailable::$quantities=array();StockAvailable::$ordering=array();StockAvailable::$writes=array();StockAvailable::$fail=false;}
foreach(array(0,-1,-50) as $quantity){
 list($controller,$module,$cart)=checkoutFixture();resetServiceStock();
 StockAvailable::$quantities=array(1=>array(88=>$quantity,99=>0),2=>array(188=>0));StockAvailable::$ordering[1][88]=0;
 check(checkoutRedirect($controller)==='order-confirmation'&&$module->validationCalls===1,'Single-click checkout succeeds after zero/negative service stock: '.$quantity);
 check(StockAvailable::$quantities[1][88]===JooimCodFeeStock::RESERVE&&StockAvailable::$ordering[1][88]===1,'Service reserve and out-of-stock permission repaired');
 check(StockAvailable::$quantities[1][99]===0&&StockAvailable::$quantities[2][188]===0,'Merchandise and other shop stock remain untouched');
 check(in_array(array('quantity',88,1,JooimCodFeeStock::RESERVE,false),StockAvailable::$writes,true),'Repair uses native shop-scoped quantity API without artificial stock movement');
}
resetServiceStock();$hiddenProduct=new Product(88);$hiddenProduct->available_for_order=false;JooimCodFeeStock::ensure($hiddenProduct,1);check($hiddenProduct->available_for_order===false,'Stock recovery never makes service publicly purchasable');
resetServiceStock();StockAvailable::$quantities[1][88]=17;
JooimCodFeeStock::ensure(new Product(88),1);
check(StockAvailable::$writes===array()&&StockAvailable::$quantities[1][88]===17,'Positive reserve is retained without unnecessary writes');
StockAvailable::$ordering[1][88]=0;JooimCodFeeStock::ensure(new Product(88),1);
check(StockAvailable::$quantities[1][88]===17&&StockAvailable::$ordering[1][88]===1,'Ordering permission repaired without resetting positive stock');
foreach(array(array(99,1),array(88,2),array(188,1)) as $target){
 $before=StockAvailable::$writes;
 try{JooimCodFeeStock::ensure(new Product($target[0]),$target[1]);check(false,'Invalid stock owner accepted');}catch(RuntimeException $e){check(StockAvailable::$writes===$before,'Invalid merchandise/foreign shop cannot be replenished');}
}
resetServiceStock();StockAvailable::$quantities[2][188]=0;JooimCodFeeStock::ensure(new Product(188),2);
check(StockAvailable::$quantities[2][188]===JooimCodFeeStock::RESERVE,'Second shop restores its own service');
list($controller,$module,$cart)=checkoutFixture();resetServiceStock();StockAvailable::$quantities[1][88]=0;StockAvailable::$fail=true;
check(checkoutRedirect($controller)==='order'&&$module->validationCalls===0&&!isset($cart->items[88]),'Failed stock repair safely rejects order and cleans pending fee');
check($module->feeFailureCode()==='fee_stock','Stock repair failure has fixed diagnostic stage');
resetServiceStock();
echo 'PASS: '.($count-$initialCount).' native service-stock recovery/isolation/checkout checks (synthetic storage).'.PHP_EOL;
