<?php
require __DIR__.'/checkout.php';
$initialCount=$count;
class Zone {public $id;public function __construct($id){$this->id=$id;}public static function getZones(){return array(array('id_zone'=>2,'name'=>'Europe'));}}
class TaxRulesGroup {public $id;public function __construct($id){$this->id=$id;}public static function getTaxRulesGroups(){return array(array('id_tax_rules_group'=>5,'name'=>'VAT'));}}
class CodAdminRulesModule extends JooimCodCheckoutModule {
 public $permission=true,$testLocale='en';
 public function getPermission($name){return $this->permission;}
 protected function renderJooboxSupportPanel(){return '<div class="panel">Support</div>';}
 protected function renderUpdateCheckPanel(){return '<div class="panel">Updates</div>';}
 public function l($text,$specific=false,$locale=null){return parent::l($text,$specific,$this->testLocale);}
}
function adminFixture(){
 list($controller,$original,$cart,$context)=checkoutFixture();
 $module=(new ReflectionClass('CodAdminRulesModule'))->newInstanceWithoutConstructor();
 foreach(array('context'=>$context,'name'=>'jooim_cash_on_delivery','displayName'=>'Cash on Delivery – COD Payment','version'=>'1.00.00','active'=>true,'id'=>9) as $key=>$value){$module->$key=$value;}
 $context->language=(object)array('id'=>1,'iso_code'=>'en','locale'=>'en-US');
 $context->employee=new class {public $canEdit=true;public function can($a,$c){return $this->canEdit;}public function hasAuthOnShop($shop){return $shop===1;}};
 Tools::$input=array();Shop::$scope=Shop::CONTEXT_SHOP;$_SERVER['REQUEST_METHOD']='GET';
 return array($module,$context);
}
function domRules($html){$old=libxml_use_internal_errors(true);$d=new DOMDocument();try{$d->loadHTML('<?xml encoding="UTF-8">'.$html);return new DOMXPath($d);}finally{libxml_clear_errors();libxml_use_internal_errors($old);}}
function rulePost($module,$action='saveJooimCod',$id='0'){
 return array($action=>'1','rule_id'=>$id,'confirm_delete'=>'1','rules_revision'=>JooimCodRulesAdmin::revision($module->rules()),'settings_shop_id'=>'1','jooim_portfolio_shop'=>'1','token'=>Tools::getAdminTokenLite('AdminModules'),'carrier'=>'11','zone'=>'2','type'=>'fixed','fee'=>'6.5','minimum'=>'15','maximum'=>'100','free_from'=>'0','currencies'=>array('1','3'),'active'=>'1','tax_included'=>'1','tax_group'=>'5','state'=>'12');
}
list($module,$context)=adminFixture();$rules=$module->rules();$rules[]=$rules[0];$rules[1]['fee']=9;JooimCodShopSettings::write('JOOIM_COD_RULES',$rules,1);
$html=$module->getContent();$x=domRules($html);
check($x->query('//table[contains(@class,"jooim-cod-table")]/tbody/tr')->length===2,'Default view shows every rule in table');
check($x->query('//form[contains(@class,"jooim-cod-editor")]')->length===0,'List does not show editor');
check(strpos($html,'DPD &amp; Parcel')!==false&&strpos($html,'DPD &amp;amp; Parcel')===false,'Carrier name entities decoded and escaped exactly once');
check($x->query('//dialog[@data-cod-dialog]//button[@name="deleteJooimCod"]')->length===1,'List includes one explicit modal confirmation');
check($x->query('//a[@data-cod-delete]')->length===2,'Each row has its own delete trigger');
Tools::$input=array('add_rule'=>'1');$x=domRules($module->getContent());
check($x->query('//form[contains(@class,"jooim-cod-editor")]')->length===1&&$x->query('//table[contains(@class,"jooim-cod-table")]')->length===0,'Add is standalone form without table');
check($x->query('//input[@name="rule_id"]')->item(0)->getAttribute('value')==='-1','Add creates a new rule only on save');
Tools::$input=array('edit_rule'=>'1');$x=domRules($module->getContent());
check($x->query('//table[contains(@class,"jooim-cod-table")]')->length===0&&$x->query('//input[@name="fee"]')->item(0)->getAttribute('value')==='9','Edit opens selected prefilled rule alone');
$before=$module->rules();Tools::$input=array('delete_rule'=>'1');$x=domRules($module->getContent());
check($module->rules()===$before&&$x->query('//button[@name="deleteJooimCod"]')->length===1,'GET delete opens fallback confirmation without mutation');
Tools::$input=array('edit_rule'=>'999');$html=$module->getContent();check(strpos($html,'Invalid rule.')!==false&&domRules($html)->query('//form[contains(@class,"jooim-cod-editor")]')->length===0,'Invalid row does not silently become a new form');
Tools::$input=rulePost($module);$_SERVER['REQUEST_METHOD']='POST';$html=$module->getContent();
check($module->rules()[0]['fee']===6.5&&count($module->rules())===2&&$module->rules()[1]['fee']===9,'Save edits correct row and retains priority/other rule');
check(domRules($html)->query('//table[contains(@class,"jooim-cod-table")]')->length===1&&domRules($html)->query('//form[contains(@class,"jooim-cod-editor")]')->length===0,'Successful save returns to list');
Tools::$input=rulePost($module,'saveJooimCod','-1');$module->getContent();check(count($module->rules())===3,'New rule appends without replacing existing rows');
$before=$module->rules();Tools::$input=rulePost($module);Tools::$input['fee']='-2';Tools::$input['minimum']='23';$html=$module->getContent();$x=domRules($html);
check($module->rules()===$before&&$x->query('//table[contains(@class,"jooim-cod-table")]')->length===0,'Validation failure preserves stored rules and standalone form');
check($x->query('//input[@name="minimum"]')->item(0)->getAttribute('value')==='23','Validation failure preserves entered fields');
foreach(array('unconfirmed','stale','csrf','shop','permission','get','busy') as $case){
 $before=$module->rules();Tools::$input=rulePost($module,'deleteJooimCod','1');$_SERVER['REQUEST_METHOD']='POST';$context->employee->canEdit=true;Db::$locked=true;
 if($case==='unconfirmed'){unset(Tools::$input['confirm_delete']);}
 if($case==='stale'){Tools::$input['rules_revision']=str_repeat('0',64);}
 if($case==='csrf'){Tools::$input['token']='invalid';}
 if($case==='shop'){Tools::$input['jooim_portfolio_shop']='2';}
 if($case==='permission'){$context->employee->canEdit=false;}
 if($case==='get'){$_SERVER['REQUEST_METHOD']='GET';}
 if($case==='busy'){Db::$locked=false;}
 $module->getContent();check($module->rules()===$before,'Unsafe delete rejected: '.$case);
}
Db::$locked=true;$context->employee->canEdit=true;$_SERVER['REQUEST_METHOD']='POST';Tools::$input=rulePost($module,'deleteJooimCod','1');$before=$module->rules();$html=$module->getContent();
check($module->rules()===array($before[0],$before[2]),'Confirmed delete removes only chosen rule and preserves order');
$stale=rulePost($module,'deleteJooimCod','1');$latest=$module->rules();array_unshift($latest,$latest[0]);JooimCodShopSettings::write('JOOIM_COD_RULES',$latest,1);Tools::$input=$stale;$module->getContent();check($module->rules()===$latest,'Shifted row indices cannot delete another rule from a stale table');
$module->testLocale='sk';Tools::$input=array();$html=$module->getContent();check(strpos($html,'Späť')===false&&strpos($html,'Zrušiť')!==false,'Modal labels use module language');
if(in_array('--preview',$argv,true)){
 $context->language=(object)array('id'=>2,'iso_code'=>'sk','locale'=>'sk-SK');
 $out=__DIR__.'/../docs/cod-admin-previews';if(!is_dir($out)){mkdir($out,0700,true);}
 foreach(array('list'=>array(),'add'=>array('add_rule'=>'1'),'edit'=>array('edit_rule'=>'0')) as $name=>$input){Tools::$input=$input;$_SERVER['REQUEST_METHOD']='GET';file_put_contents($out.'/'.$name.'.html',$module->getContent());}
}
echo 'PASS: '.($count-$initialCount).' rule list/editor/confirmation/CSRF/shop/permission/stale-row checks (synthetic platform).'.PHP_EOL;
