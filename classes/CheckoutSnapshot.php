<?php
/** Only checkout-relevant data participates in the signed confirmation. */
final class JooimCodCheckoutSnapshot
{
    public static function rules(array $rules)
    {
        $result = array();
        foreach ($rules as $rule) {
            $object = isset($rule['obj']) ? $rule['obj'] : (object) $rule;
            $snapshot = array('id' => (int) $object->id);
            foreach (array('reduction_percent', 'reduction_amount', 'reduction_tax', 'reduction_currency', 'reduction_product',
                'reduction_exclude_special', 'free_shipping', 'gift_product', 'gift_product_attribute', 'priority',
                'minimum_amount', 'minimum_amount_tax', 'minimum_amount_currency', 'minimum_amount_shipping') as $key) {
                $snapshot[$key] = sprintf('%.12F', isset($object->$key) ? (float) $object->$key : 0);
            }
            foreach (array('date_from', 'date_to') as $key) { $snapshot[$key] = isset($object->$key) ? (string) $object->$key : ''; }
            $result[] = $snapshot;
        }
        return $result;
    }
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
