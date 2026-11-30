<?php
if (!defined('_PS_VERSION_')) { exit; }

/** Rule-list/editor presentation; writes remain behind the module's shop/CSRF boundary. */
final class JooimCodRulesAdmin
{
    private $module;
    private $context;
    private $path;
    public function __construct($module, $context, $path) { $this->module=$module;$this->context=$context;$this->path=$path; }
    private function l($text) { return $this->module->l($text, 'jooim_cash_on_delivery'); }
    private function e($text) { return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    private function name($text) { return html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
    public static function revision(array $rules) { return hash('sha256', json_encode($rules)); }
    private function icon($kind)
    {
        $paths=array('add'=>'<path d="M12 5v14M5 12h14"/>','edit'=>'<path d="m15 5 4 4M4 20l4-1L20 7a2.8 2.8 0 0 0-4-4L4 15z"/>','delete'=>'<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>','back'=>'<path d="m10 5-7 7 7 7M3 12h18"/>');
        return '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$paths[$kind].'</svg>';
    }
    private function hidden(array $values)
    {
        $html='';foreach($values as $key=>$value){$html.='<input type="hidden" name="'.$this->e($key).'" value="'.$this->e($value).'">';}return $html;
    }
    private function assets()
    {
        $html='';foreach(array('css/cod-rules.css','js/cod-rules.js') as $file){
            $url=$this->e($this->path.'views/'.$file.'?v='.substr(hash_file('sha256',__DIR__.'/../views/'.$file),0,12));
            $html.=substr($file,-3)==='.js'?'<script defer src="'.$url.'"></script>':'<link rel="stylesheet" href="'.$url.'">';
        }return $html;
    }
    private function selectInput($name,$label,array $options,$value,$multiple=false)
    {
        $html='<div class="form-group"><label for="jooim-rule-'.$name.'">'.$this->e($label).'</label><select class="form-control" id="jooim-rule-'.$name.'" name="'.$name.($multiple?'[]':'').'"'.($multiple?' multiple':'').'>';
        foreach($options as $id=>$text){$selected=$multiple?in_array((int)$id,(array)$value,true):(string)$id===(string)$value;
            $html.='<option value="'.$this->e($id).'"'.($selected?' selected':'').'>'.$this->e($text).'</option>';
        }return $html.'</select></div>';
    }
    private function deleteConfirmation($url,array $hidden,$standalone=false,$label='')
    {
        $start=$standalone?'<section class="jooim-cod-confirm">':'<dialog class="jooim-cod-dialog" data-cod-dialog aria-labelledby="cod-delete-title">';
        $html=$start.'<h4 id="cod-delete-title">'.$this->e($this->l('Delete this rule?')).'</h4><p data-cod-delete-label>'.$this->e($label).'</p><p>'.$this->e($this->l('This action cannot be undone.')).'</p>';
        $html.='<form method="post" action="'.$this->e($url).'">'.$this->hidden($hidden+array('confirm_delete'=>'1'));
        $html.='<div class="jooim-cod-actions"><a class="btn btn-default" href="'.$this->e($url).'" data-cod-cancel>'.$this->e($this->l('Cancel')).'</a><button type="submit" class="btn btn-danger" name="deleteJooimCod" value="1">'.$this->e($this->l('Delete selected rule')).'</button></div></form>';
        return $html.($standalone?'</section>':'</dialog>');
    }
    public function render($failedSave=false)
    {
        $rules=$this->module->rules();
        $url=AdminController::$currentIndex.'&configure='.$this->module->name.'&token='.Tools::getAdminTokenLite('AdminModules');
        $edit=Tools::getValue('edit_rule',null);$delete=Tools::getValue('delete_rule',null);
        $add=Tools::getValue('add_rule',null)==='1';
        if($failedSave){$edit=Tools::getValue('rule_id',null);$add=$edit==='-1'||$edit===-1;}
        $index=$edit===null?-1:filter_var($edit,FILTER_VALIDATE_INT);
        if ($add) { $index=-1; }
        $invalid=$edit!==null&&(!$add&&($index===false||$index<0||!isset($rules[$index])));
        $form=(!$invalid&&($add||$edit!==null));
        $rule=isset($rules[$index])?$rules[$index]:array('carrier'=>0,'zone'=>0,'type'=>'fixed','fee'=>0,'minimum'=>0,'maximum'=>0,'free_from'=>0,'currencies'=>array(),'active'=>0,'tax_included'=>1,'tax_group'=>0,'state'=>Configuration::get('PS_OS_COD_VALIDATION'));
        $rule['state']=JooimCodOrderState::ensure();
        $carriers=array();$carrierNames=array();$selectedCarrier=0;
        foreach(Carrier::getCarriers((int)$this->context->language->id,false,false,false,null,Carrier::ALL_CARRIERS) as $carrier){
            $name=$this->name($carrier['name']);$carriers[$carrier['id_carrier']]=$name.' (#'.$carrier['id_carrier'].')';$carrierNames[$carrier['id_reference']]=$name;
            if((int)$carrier['id_reference']===(int)$rule['carrier']){$selectedCarrier=(int)$carrier['id_carrier'];}
        }
        $zones=array();foreach(Zone::getZones() as $row){$zones[$row['id_zone']]=$this->name($row['name']);}
        $currencies=array();foreach(Currency::getCurrencies(false,true) as $row){$currencies[$row['id_currency']]=$row['iso_code'];}
        $base=new Currency((int)Configuration::get('PS_CURRENCY_DEFAULT',null,(int)$this->context->shop->id_shop_group,(int)$this->context->shop->id));
        $money=function($value)use($base){return $this->context->getCurrentLocale()->formatPrice($value,$base->iso_code);};
        $hidden=array('settings_shop_id'=>(int)$this->context->shop->id,'rules_revision'=>self::revision($rules),'token'=>Tools::getAdminTokenLite('AdminModules'));
        $html=$this->assets().'<div class="jooim-cod-rules" data-cod-rules><div class="jooim-cod-toolbar"><div><h3>'.$this->e($this->l('Cash on delivery rules')).'</h3><p class="jooim-cod-shop">'.$this->e($this->l('Settings for this shop')).': <strong>'.$this->e($this->context->shop->name).'</strong></p></div>';
        $html.=$form?'<a class="btn btn-default" href="'.$this->e($url).'">'.$this->icon('back').$this->e($this->l('Back to rules')).'</a>':'<a class="btn btn-primary" href="'.$this->e($url.'&add_rule=1').'">'.$this->icon('add').$this->e($this->l('Add new rule')).'</a>';
        $html.='</div>';
        if($invalid){$html.='<div class="alert alert-danger">'.$this->e($this->l('Invalid rule.')).'</div>';}
        if($delete!==null){
            $id=filter_var($delete,FILTER_VALIDATE_INT);
            if($id===false||$id<0||!isset($rules[$id])){$html.='<div class="alert alert-danger">'.$this->e($this->l('Invalid rule.')).'</div>';}
            else{return $html.$this->deleteConfirmation($url,$hidden+array('rule_id'=>$id),true,'#'.($id+1).' · '.($carrierNames[$rules[$id]['carrier']]??$this->l('Not available'))).'</div>';}
        }
        $html.='<p class="jooim-cod-help">'.$this->e($this->l('First matching rule wins. Amounts use the shop default currency. Offer limits use products after product and cart discounts, including tax, without shipping, gift wrapping or the COD fee. Fee calculation and Free from use the full cart total before the COD fee. PrestaShop applies coupons natively; split shipments remain unsupported.')).'</p>';
        if(!$form){
            if(!$rules){return $html.'<div class="jooim-cod-empty">'.$this->e($this->l('No rules have been created yet.')).'</div></div>';}
            $html.='<div class="jooim-cod-table-scroll"><table class="table jooim-cod-table"><caption class="sr-only">'.$this->e($this->l('Cash on delivery rules')).'</caption><thead><tr><th scope="col">#</th>';
            foreach(array($this->l('Carrier'),$this->l('Fee'),$this->l('Offer from'),$this->l('Offer up to (0 = unlimited)'),$this->l('Allowed currencies'),$this->l('Active'),$this->l('Actions')) as $label){$html.='<th scope="col">'.$this->e($label).'</th>';}
            $html.='</tr></thead><tbody>';
            foreach($rules as $id=>$item){
                $name=$carrierNames[$item['carrier']]??($this->l('Carrier reference').' #'.(int)$item['carrier']);$label='#'.($id+1).' · '.$name;
                $currencyLabels=array();foreach($item['currencies'] as $currency){$currencyLabels[]=$currencies[$currency]??('#'.(int)$currency);}
                $html.='<tr><td><span class="jooim-cod-priority">'.($id+1).'</span></td><th scope="row">'.$this->e($name).'<small>'.$this->e($this->l('Zone').': '.($zones[$item['zone']]??('#'.(int)$item['zone']))).'</small></th>';
                $html.='<td class="jooim-cod-amount">'.$this->e($item['type']==='percent'?(string)$item['fee'].' %':$money($item['fee'])).'<small>'.$this->e($item['type']==='percent'?$this->l('Percentage'):$this->l('Fixed amount')).'</small></td>';
                $html.='<td class="jooim-cod-amount">'.$this->e($money($item['minimum'])).'</td><td class="jooim-cod-amount">'.$this->e($item['maximum']>0?$money($item['maximum']):'—').'</td><td>'.$this->e(implode(', ',$currencyLabels)).'</td>';
                $html.='<td><span class="jooim-cod-status'.($item['active']?' is-active':'').'">'.$this->e($item['active']?$this->l('Active'):$this->l('Inactive')).'</span></td><td><div class="jooim-cod-row-actions">';
                $html.='<a class="btn btn-default" href="'.$this->e($url.'&edit_rule='.$id).'" title="'.$this->e($this->l('Edit').' '.$label).'" aria-label="'.$this->e($this->l('Edit').' '.$label).'">'.$this->icon('edit').'</a>';
                $html.='<a class="btn btn-default jooim-cod-delete" href="'.$this->e($url.'&delete_rule='.$id).'" data-cod-delete="'.$id.'" data-cod-label="'.$this->e($label).'" title="'.$this->e($this->l('Delete selected rule').' '.$label).'" aria-label="'.$this->e($this->l('Delete selected rule').' '.$label).'">'.$this->icon('delete').'</a></div></td></tr>';
            }
            return $html.'</tbody></table></div>'.$this->deleteConfirmation($url,$hidden+array('rule_id'=>'' )).'</div>';
        }
        if($failedSave){
            foreach(array('zone','type','fee','minimum','maximum','free_from','active','tax_included','tax_group','state') as $field){$value=Tools::getValue($field,null);if(is_scalar($value)){$rule[$field]=$value;}}
            $values=Tools::getValue('currencies',array());$rule['currencies']=is_array($values)?array_map('intval',array_filter($values,'is_scalar')):array();
            $carrier=Tools::getValue('carrier',null);if(is_scalar($carrier)){$selectedCarrier=$carrier;}
        }
        $rule['state']=JooimCodOrderState::ensure();
        $states=array($rule['state']=>JooimCodOrderState::label(array('iso_code'=>$this->context->language->iso_code)));
        $taxGroups=array(0=>$this->l('No tax'));foreach(TaxRulesGroup::getTaxRulesGroups() as $row){$taxGroups[$row['id_tax_rules_group']]=$this->name($row['name']);}
        $html.='<form class="jooim-cod-editor" method="post" action="'.$this->e($url).'">'.$this->hidden($hidden+array('rule_id'=>$add?-1:$index));
        $html.='<h4>'.$this->e($add?$this->l('Add new rule'):$this->l('Edit')).'</h4><div class="jooim-cod-fields">';
        $html.=$this->selectInput('carrier',$this->l('Carrier'),$carriers,$selectedCarrier).$this->selectInput('zone',$this->l('Carrier zone'),$zones,$rule['zone']);
        $html.=$this->selectInput('type',$this->l('Fee type'),array('fixed'=>$this->l('Fixed amount'),'percent'=>$this->l('Percentage')),$rule['type']);
        foreach(array('fee'=>$this->l('Fee'),'minimum'=>$this->l('Offer from'),'maximum'=>$this->l('Offer up to (0 = unlimited)'),'free_from'=>$this->l('Free from (0 = disabled)')) as $field=>$label){$html.='<div class="form-group"><label for="jooim-rule-'.$field.'">'.$this->e($label).'</label><input class="form-control" id="jooim-rule-'.$field.'" name="'.$field.'" type="number" min="0" step="0.000001" required value="'.$this->e($rule[$field]).'"></div>';}
        $html.=$this->selectInput('currencies',$this->l('Allowed currencies'),$currencies,$rule['currencies'],true);
        $html.=JooimPortfolioAdmin::toggle('active',$this->l('Active'),$rule['active']).JooimPortfolioAdmin::toggle('tax_included',$this->l('Entered fee includes tax'),$rule['tax_included']);
        $html.=$this->selectInput('tax_group',$this->l('Fee tax rules group'),$taxGroups,$rule['tax_group']).$this->selectInput('state',$this->l('Initial unpaid order state'),$states,$rule['state']);
        return $html.'</div><div class="jooim-cod-actions"><button class="btn btn-primary" type="submit" name="saveJooimCod" value="1">'.$this->e($this->l('Save')).'</button><a class="btn btn-default" href="'.$this->e($url).'">'.$this->e($this->l('Back to rules')).'</a></div></form></div>';
    }
}
