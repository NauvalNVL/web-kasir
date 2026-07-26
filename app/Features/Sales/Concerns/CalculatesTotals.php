<?php

namespace App\Features\Sales\Concerns;

trait CalculatesTotals
{
    protected function getTaxRate(): float
    {
        return 0.10;
    }

    protected function calculateTax(float $taxableAmount): float
    {
        return $taxableAmount * $this->getTaxRate();
    }

    protected function calculateGrandTotal(float $subtotal, float $discount = 0.00): float
    {
        $taxableAmount = max(0.00, $subtotal - $discount);
        $tax = $this->calculateTax($taxableAmount);
        return $taxableAmount + $tax;
    }
}
