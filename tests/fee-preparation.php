<?php
require __DIR__.'/checkout.php';
$initialCount=$count;
class FeeHookCart extends JooimCodCheckoutCart {
    public $feeModule;
    public $denyInsertion=false;
    public function updateQty($qty,$id,$attribute,$custom,$operator,$address) {
        if($this->denyInsertion){return false;}
        $product=new Product($id,false,null,$this->id_shop);$product->available_for_order=false;
        if($this->feeModule->quantityHookRegistered){$this->feeModule->hookActionCartUpdateQuantityBefore(array('cart'=>$this,'product'=>$product));}
        if(!$product->available_for_order){return false;}
        return parent::updateQty($qty,$id,$attribute,$custom,$operator,$address);
    }
}
function feeFixture(){
    list($controller,$module,$old,$context)=checkoutFixture();
    $module->removePendingFee($old);
    $cart=new FeeHookCart();foreach(get_object_vars($old) as $key=>$value){$cart->$key=$value;}
    $cart->feeModule=$module;$context->cart=$cart;
    return array($controller,$module,$cart,$context);
}
list($controller,$module,$cart,$context)=feeFixture();$module->quantityHookRegistered=false;
check($cart->updateQty(1,88,0,false,'up',2)===false,'Missing hook rejects service insertion outside authorized flow');
refreshCheckoutInputs($controller,$context);Cache::$cleaned=array();
check(checkoutRedirect($controller)==='order-confirmation'&&$module->validationCalls===1,'Single checkout POST repairs hook and creates native order');
check(in_array('hook_module_exec_list*',Cache::$cleaned,true)&&in_array('hook_module_list',Cache::$cleaned,true),'Repair invalidates cached hook lists');
check(isset($cart->items[88])&&$module->quantityHookRegistered,'Native service retained in completed order');
check($module->hookRegistrationCalls===array(array('actionCartUpdateQuantityBefore',array(1))),'Repair scoped to shop and required hook');
list($controller,$module,$cart,$context)=feeFixture();refreshCheckoutInputs($controller,$context);
check(checkoutRedirect($controller)==='order-confirmation'&&$module->hookRegistrationCalls===array(),'Existing hook registration is not rewritten');
foreach(array('hook','price','quantity') as $failure){
    list($controller,$module,$cart,$context)=feeFixture();refreshCheckoutInputs($controller,$context);PrestaShopLogger::$logs=array();
    if($failure==='hook'){$module->quantityHookRegistered=false;$module->hookRegistrationAllowed=false;$code='quantity_hook';}
    if($failure==='price'){SpecificPrice::$failAdd=true;$code='specific_price_save';}
    if($failure==='quantity'){$cart->denyInsertion=true;$code='cart_quantity_update';}
    check(checkoutRedirect($controller)==='order'&&!isset($cart->items[88])&&empty(SpecificPrice::$prices[$cart->id][88])&&$module->validationCalls===0,'Preparation failure cleans pending price/item: '.$failure);
    SpecificPrice::$failAdd=false;
    check(strpos(PrestaShopLogger::$logs[0][0],'; fee='.$code.'; error=RuntimeException')!==false,'Fixed preparation stage logged: '.$failure);
}
echo 'PASS: '.($count-$initialCount).' single-POST fee hook/price/insertion regression checks (synthetic storage).'.PHP_EOL;
