<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerProductPrice;
use App\Models\Product;

/**
 * Cálculo de precios y totales de una venta en el servidor.
 *
 * Regla de precio (la misma que usa AddProductsForm.vue): precio
 * preferencial del cliente si existe; si no, costo_venta del producto.
 * El precio que manda el navegador se ignora.
 */
class SalePricing
{
    public static function unitPrice($clientUserId, $productId): float
    {
        $customerId = Customer::where('user_id', $clientUserId)->value('id');

        if ($customerId) {
            $preferred = CustomerProductPrice::where('customer_id', $customerId)
                ->where('product_id', $productId)
                ->value('price');

            if ($preferred !== null && is_numeric($preferred)) {
                return (float) $preferred;
            }
        }

        return (float) (Product::whereKey($productId)->value('costo_venta') ?? 0);
    }

    /**
     * Calcula cada renglón y los totales.
     *
     * @return array{lines: array, gross: float, discounts: float, subtotal: float, iva: float, total: float}
     */
    public static function calculate($clientUserId, array $products): array
    {
        $lines = [];
        $gross = $discounts = $subtotal = $ivaTotal = 0;

        foreach ($products as $product) {
            $quantity = (float) ($product['quantity'] ?? 0);
            $unitPrice = static::unitPrice($clientUserId, $product['product_id'] ?? null);
            $discount = (float) ($product['discount'] ?? 0);
            $iva = (float) ($product['iva'] ?? 0);

            $base = $quantity * $unitPrice;
            $discountAmount = $base * $discount / 100;
            $discounted = $base - $discountAmount;
            $ivaAmount = $discounted * $iva / 100;

            $gross += $base;
            $discounts += $discountAmount;
            $subtotal += $discounted;
            $ivaTotal += $ivaAmount;

            $lines[] = [
                'product_id' => $product['product_id'] ?? null,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount' => $discount,
                'iva' => $iva,
                'subtotal' => $discounted,
                'total_with_iva' => $discounted + $ivaAmount,
            ];
        }

        return [
            'lines' => $lines,
            'gross' => round($gross, 2),
            'discounts' => round($discounts, 2),
            'subtotal' => round($subtotal, 2),
            'iva' => round($ivaTotal, 2),
            'total' => round($subtotal + $ivaTotal, 2),
        ];
    }
}
