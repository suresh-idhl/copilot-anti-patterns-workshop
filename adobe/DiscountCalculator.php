<?php

namespace Vendor\Module\Model;

class DiscountCalculator
{
    /**
     * Apply percentage discount to grand total.
     *
     * @param float $grandTotal
     * @param float $discountPercent 0–100
     * @return float
     */
    public function applyPercentDiscount(float $grandTotal, float $discountPercent): float
    {
        // BUGS:
        // - No guard for negative totals or percent > 100
        // - Rounding can introduce 0.01 differences for large orders
        $discount = $grandTotal * ($discountPercent / 100);
        $newTotal = $grandTotal - $discount;

        return (float) $newTotal;
    }
}
