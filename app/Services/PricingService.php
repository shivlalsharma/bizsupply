<?php

namespace App\Services;

use App\Models\Product;

class PricingService
{
    public function calculateForProduct(Product $product, int $quantity): array
    {
        $unitPrice = $product->getPriceForQuantity($quantity);
        $subtotal = round($unitPrice * $quantity, 2);
        $gstRate = (float) $product->gst_rate;
        $gstAmount = round(($subtotal * $gstRate) / 100, 2);
        $total = round($subtotal + $gstAmount, 2);

        $regularSubtotal = round((float) $product->regular_price * $quantity, 2);
        $savings = max(0, round($regularSubtotal - $subtotal, 2));

        return [
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'regular_price' => (float) $product->regular_price,
            'subtotal' => $subtotal,
            'gst_rate' => $gstRate,
            'gst_amount' => $gstAmount,
            'total' => $total,
            'savings' => $savings,
        ];
    }
}
