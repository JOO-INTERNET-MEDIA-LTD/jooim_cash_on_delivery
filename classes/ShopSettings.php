<?php
/** Per-shop keys remain isolated even when PrestaShop multishop is toggled. */
final class JooimCodShopSettings
{
    public static function key($name, $shopId)
    {
        if ((int) $shopId <= 0) {
            throw new InvalidArgumentException('A concrete shop is required.');
        }
        return $name.'_SHOP_'.(int) $shopId;
    }

    public static function read($name, $shopId)
    {
        // IDs 0/0 deliberately select the global scope of an already shop-specific key.
        $value = Configuration::get(self::key($name, $shopId), null, 0, 0);
        $decoded = json_decode((string) $value, true);
        return is_array($decoded) ? $decoded : array();
    }

    public static function exists($name, $shopId)
    {
        $key = self::key($name, $shopId);
        Configuration::get($key, null, 0, 0); // Initialize PrestaShop's configuration cache.
        return Configuration::hasKey($key);
    }

    public static function write($name, array $value, $shopId)
    {
        return Configuration::updateGlobalValue(self::key($name, $shopId), json_encode($value));
    }

    public static function legacyValue($name, $shopId)
    {
        // Configuration::get ignores an explicit shop ID when multishop is disabled.
        // Read only this module's exact legacy shop row, without scope inheritance.
        return Db::getInstance()->getValue('SELECT value FROM `'._DB_PREFIX_."configuration` WHERE name='".pSQL($name)."' AND id_shop=".(int) $shopId);
    }
}
