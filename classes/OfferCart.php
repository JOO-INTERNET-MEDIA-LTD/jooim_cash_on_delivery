<?php
if (!defined('_PS_VERSION_')) { exit; }

/** Read-only native cart view excluding COD service products. Never saved. */
class JooimCodOfferCart extends Cart
{
    private $offerProducts = array();
    private $offerRules = array();

    public function __construct(Cart $source, array $products, array $rules)
    {
        parent::__construct();
        foreach ((new ReflectionObject($source))->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            $key = $property->getName();
            if (!$property->isStatic() && $property->isInitialized($source) && property_exists($this, $key)) { $this->$key = $property->getValue($source); }
        }
        $this->offerProducts = $products;
        $this->offerRules = $rules;
    }

    public function getProducts($refresh = false, $id_product = false, $id_country = null, $fullInfos = true, bool $keepOrderPrices = false)
    {
        if (!$id_product) { return $this->offerProducts; }
        return array_values(array_filter($this->offerProducts, function ($row) use ($id_product) {
            return (int) $row['id_product'] === (int) $id_product;
        }));
    }

    public function getCartRules($filter = 1, $autoAdd = true, $useOrderPrices = false)
    {
        return array_values(array_filter($this->offerRules, function ($row) use ($filter) {
            $rule = isset($row['obj']) ? $row['obj'] : (object) $row;
            if ($filter === 2) { return !empty($rule->free_shipping); }
            if ($filter === 3) { return !empty($rule->reduction_percent) || !empty($rule->reduction_amount); }
            if ($filter === 4) { return !empty($rule->gift_product); }
            return true;
        }));
    }

    public function getOrderTotal($withTaxes = true, $type = 3, $products = null, $id_carrier = null, $use_cache = false, bool $keepOrderPrices = false)
    {
        return parent::getOrderTotal($withTaxes, $type, $products === null ? $this->offerProducts : $products, $id_carrier, false, $keepOrderPrices);
    }

    public function getTotalWeight($products = null)
    {
        return parent::getTotalWeight($products === null ? $this->offerProducts : $products);
    }

    public function getPackageShippingCost($id_carrier = null, $use_tax = true, $default_country = null, $product_list = null, $id_zone = null, bool $keepOrderPrices = false)
    {
        // Native keys omit the filtered cart view. Never leak its shipping quote to checkout.
        Cache::clean('getPackageShippingCost_'.(int) $this->id.'_*');
        try {
            return parent::getPackageShippingCost($id_carrier, $use_tax, $default_country, $product_list === null ? $this->offerProducts : $product_list, $id_zone, $keepOrderPrices);
        } finally { Cache::clean('getPackageShippingCost_'.(int) $this->id.'_*'); }
    }

    public function add($autoDate = true, $nullValues = false) { throw new RuntimeException('Read-only COD quote.'); }
    public function update($nullValues = false) { throw new RuntimeException('Read-only COD quote.'); }
    public function delete() { throw new RuntimeException('Read-only COD quote.'); }
    public function updateQty($quantity, $id_product, $id_product_attribute = null, $id_customization = false, $operator = 'up', $id_address_delivery = 0, ?Shop $shop = null, $auto_add_cart_rule = true, $skipAvailabilityCheckOutOfStock = false, bool $preserveGiftsRemoval = true, bool $useOrderPrices = false)
    { throw new RuntimeException('Read-only COD quote.'); }
}
