<?php
/** Read localized product labels without changing PrestaShop's active translation state. */
final class JooimCodLanguageCatalog
{
    private static $catalogues = array();

    public static function message($source, array $language)
    {
        $candidates = array();
        foreach (array('locale', 'language_code', 'iso_code') as $field) {
            if (!empty($language[$field])) {
                $candidate = strtolower(str_replace('_', '-', (string) $language[$field]));
                $candidates[] = $candidate;
                $candidates[] = explode('-', $candidate)[0];
            }
        }
        $candidates[] = 'en';
        $key = '<{jooim_cash_on_delivery}prestashop>jooim_cash_on_delivery_'.md5($source);
        foreach (array_unique($candidates) as $iso) {
            if (!preg_match('/^[a-z]{2,3}(?:-[a-z]{2})?$/', $iso)) { continue; }
            $catalogue = self::load($iso);
            if (isset($catalogue[$key])) { return $catalogue[$key]; }
        }
        return $source;
    }

    private static function load($iso)
    {
        if (!isset(self::$catalogues[$iso])) {
            $path = __DIR__.'/../translations/'.$iso.'.php';
            self::$catalogues[$iso] = array();
            if (is_file($path)) {
                global $_MODULE;
                $previous = $_MODULE;
                try {
                    include $path;
                    self::$catalogues[$iso] = $_MODULE;
                } finally {
                    $_MODULE = $previous;
                }
            }
        }
        return self::$catalogues[$iso];
    }
}
