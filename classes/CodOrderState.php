<?php
/** Shared native COD order state. Never changes another module's states. */
final class JooimCodOrderState
{
    const KEY = 'JOOIM_COD_ORDER_STATE';
    const MODULE = 'jooim_cash_on_delivery';

    public static function ensure()
    {
        $state = self::configured();
        if ($state && self::ready($state)) { return (int) $state->id; }
        $db = Db::getInstance();
        $lock = 'jooim_cod_state_'.substr(hash('sha256', _DB_NAME_._DB_PREFIX_), 0, 32);
        if (!(int) $db->getValue("SELECT GET_LOCK('".pSQL($lock)."', 5)")) {
            throw new PrestaShopException('COD order state is unavailable.');
        }
        try {
            Configuration::loadConfiguration();
            $state = self::configured();
            if (!$state) {
                foreach (OrderState::getOrderStates((int) Configuration::get('PS_LANG_DEFAULT')) as $row) {
                    if (isset($row['module_name']) && $row['module_name'] === self::MODULE && empty($row['deleted'])) {
                        $candidate = new OrderState((int) $row['id_order_state']);
                        if (self::owned($candidate)) { $state = $candidate; break; }
                    }
                }
            }
            if (!$state) { $state = new OrderState(); $state->module_name = self::MODULE; }
            if (!self::ready($state)) {
                $state->name = array(); $state->template = array();
                foreach (Language::getLanguages(false) as $language) {
                    $id = (int) $language['id_lang'];
                    $state->name[$id] = self::label($language);
                    $state->template[$id] = 'order_conf';
                }
                $state->logable = true;
                $state->send_email = true;
                $state->paid = false;
                $state->invoice = false;
                $state->delivery = false;
                $state->shipped = false;
                $state->hidden = false;
                $state->pdf_invoice = false;
                $state->pdf_delivery = false;
                $state->unremovable = false;
                $state->deleted = false;
                $state->color = '#416B82';
                if (!$state->save()) { throw new PrestaShopException('Cannot save COD order state.'); }
                Cache::clean('OrderState::getOrderStates_*');
            }
            if (!Configuration::updateGlobalValue(self::KEY, (int) $state->id)) {
                throw new PrestaShopException('Cannot retain COD order state.');
            }
            return (int) $state->id;
        } finally {
            $db->getValue("SELECT RELEASE_LOCK('".pSQL($lock)."')");
        }
    }

    private static function owned($state)
    {
        return Validate::isLoadedObject($state) && !$state->deleted && $state->module_name === self::MODULE;
    }

    private static function configured()
    {
        $id = (int) Configuration::getGlobalValue(self::KEY);
        if (!$id) { return null; }
        $state = new OrderState($id);
        return self::owned($state) ? $state : null;
    }

    private static function ready($state)
    {
        if (!$state->logable || !$state->send_email || $state->paid) { return false; }
        if (!is_array($state->template) || !is_array($state->name)) { return false; }
        foreach (Language::getLanguages(false) as $language) {
            $id = (int) $language['id_lang'];
            if (empty($state->name[$id]) || !isset($state->template[$id]) || $state->template[$id] !== 'order_conf') { return false; }
        }
        return true;
    }

    public static function label(array $language)
    {
        $labels = array('en'=>'Cash on delivery order','sk'=>'Objednávka s dobierkou','cs'=>'Objednávka na dobírku',
            'de'=>'Nachnahmebestellung','fr'=>'Commande contre remboursement','pl'=>'Zamówienie za pobraniem',
            'es'=>'Pedido contra reembolso','it'=>'Ordine in contrassegno','pt'=>'Encomenda à cobrança',
            'nl'=>'Bestelling onder rembours','lb'=>'Bestellung géint Noremboursement','da'=>'Ordre pr. efterkrav',
            'sv'=>'Postförskottsorder','nb'=>'Postoppkravsordre','no'=>'Postoppkravsordre','fi'=>'Postiennakkotilaus',
            'uk'=>'Замовлення з післяплатою','bg'=>'Поръчка с наложен платеж','hr'=>'Narudžba pouzećem',
            'et'=>'Lunamaksuga tellimus','el'=>'Παραγγελία με αντικαταβολή','hu'=>'Utánvétes rendelés',
            'ga'=>'Ordú le híocaíocht ar sheachadadh','lv'=>'Pasūtījums ar pēcapmaksu','lt'=>'Užsakymas mokant pristatymo metu',
            'mt'=>'Ordni bi ħlas mal-kunsinna','ro'=>'Comandă cu plata ramburs','sl'=>'Naročilo po povzetju','is'=>'Póstkröfupöntun');
        $iso = explode('-', strtolower(str_replace('_', '-', (string) $language['iso_code'])))[0];
        return isset($labels[$iso]) ? $labels[$iso] : $labels['en'];
    }
}
