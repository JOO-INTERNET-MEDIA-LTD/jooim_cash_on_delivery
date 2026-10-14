<?php
/** Only checkout-relevant data participates in the signed confirmation. */
final class JooimCodCheckoutSnapshot
{
    public static function lines(array $products)
    {
        $lines = array();
        foreach ($products as $product) {
            $line = array();
            foreach (array('id_product', 'id_product_attribute', 'id_customization', 'id_address_delivery', 'cart_quantity') as $field) {
                $line[$field] = isset($product[$field]) ? (int) $product[$field] : 0;
            }
            foreach (array('price_with_reduction', 'price_with_reduction_without_tax', 'total', 'total_wt') as $field) {
                $line[$field] = sprintf('%.12F', isset($product[$field]) ? (float) $product[$field] : 0);
            }
            $lines[] = $line;
        }
        usort($lines, function ($a, $b) { return strcmp(json_encode($a), json_encode($b)); });
        return $lines;
    }
}
