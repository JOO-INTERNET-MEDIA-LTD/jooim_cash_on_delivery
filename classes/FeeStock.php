<?php
if (!defined('_PS_VERSION_')) { exit; }

/** Service-only stock maintenance through native shop/shared-stock APIs. */
final class JooimCodFeeStock
{
    const RESERVE = 1000000000;

    public static function ensure(Product $product, $shopId)
    {
        $shopId = (int) $shopId;
        if ($shopId < 1 || !Validate::isLoadedObject($product) || !$product->is_virtual
            || $product->reference !== Jooim_cash_on_delivery::FEE_REFERENCE
            || (int) $product->id_shop_default !== $shopId || !$product->isAssociatedToShop($shopId)) {
            throw new RuntimeException('Invalid COD service stock owner.');
        }
        $id = (int) $product->id;
        if ((int) StockAvailable::outOfStock($id, $shopId) !== 1) {
            StockAvailable::setProductOutOfStock($id, 1, $shopId);
        }
        if ((int) StockAvailable::getQuantityAvailableByProduct($id, 0, $shopId) <= 0) {
            // No artificial merchandise stock movement: this is a reusable service.
            StockAvailable::setQuantity($id, 0, self::RESERVE, $shopId, false);
        }
        if ((int) StockAvailable::outOfStock($id, $shopId) !== 1
            || (int) StockAvailable::getQuantityAvailableByProduct($id, 0, $shopId) <= 0) {
            throw new RuntimeException('COD service stock could not be restored.');
        }
    }
}
