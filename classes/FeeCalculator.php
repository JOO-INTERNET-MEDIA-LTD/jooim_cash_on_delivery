<?php
/** Pure rule selection/calculation. Monetary values here are in the shop base currency. */
final class JooimCodFeeCalculator
{
    public static function select(array $rules, $carrierReference, $zone, $currency, $baseTotal, $offerTotal = null)
    {
        // Eligibility limits are independent of the existing fee/free-fee calculation base.
        $offerTotal = $offerTotal === null ? $baseTotal : $offerTotal;
        foreach ($rules as $rule) {
            if (!$rule['active'] || (int) $rule['carrier'] !== (int) $carrierReference
                || (int) $rule['zone'] !== (int) $zone
                || !in_array((int) $currency, $rule['currencies'], true)
                || $offerTotal < (float) $rule['minimum']
                || ((float) $rule['maximum'] > 0 && $offerTotal > (float) $rule['maximum'])) {
                continue;
            }
            $rule['calculated_fee'] = (float) $rule['free_from'] > 0 && $baseTotal >= (float) $rule['free_from']
                ? 0.0 : ($rule['type'] === 'percent' ? $baseTotal * (float) $rule['fee'] / 100 : (float) $rule['fee']);
            return $rule;
        }
        return null;
    }
}
