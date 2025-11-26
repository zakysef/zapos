<?php

namespace App\Services;

use App\Models\Promotion;
use Illuminate\Support\Collection;

class PromotionService
{
    /**
     * Apply all active promotions to cart
     */
    public function applyPromotions(array $cartItems, float $manualDiscountPercent = 0): array
    {
        $subtotal = $this->calculateSubtotal($cartItems);
        $appliedPromotions = [];
        $totalDiscount = 0;

        // Get active promotions ordered by priority
        $promotions = Promotion::active()->byPriority()->get();

        foreach ($promotions as $promotion) {
            $discountAmount = 0;

            switch ($promotion->type) {
                case 'percent_discount':
                    $discountAmount = $this->applyPercentDiscount($subtotal, $promotion);
                    break;

                case 'fixed_discount':
                    $discountAmount = $this->applyFixedDiscount($subtotal, $promotion);
                    break;

                case 'buy_x_get_y':
                    $result = $this->applyBuyXGetY($cartItems, $promotion);
                    $cartItems = $result['cart'];
                    $discountAmount = $result['discount'];
                    break;

                case 'min_purchase':
                    $discountAmount = $this->applyMinPurchase($subtotal, $promotion);
                    break;
            }

            if ($discountAmount > 0) {
                $appliedPromotions[] = [
                    'id' => $promotion->id,
                    'name' => $promotion->name,
                    'type' => $promotion->type,
                    'discount_amount' => $discountAmount,
                ];

                $totalDiscount += $discountAmount;

                // If not stackable, stop after first applied promotion
                if (!$promotion->stackable) {
                    break;
                }
            }
        }

        // Apply manual discount (from cashier)
        $manualDiscountAmount = 0;
        if ($manualDiscountPercent > 0) {
            $afterPromoDiscount = $subtotal - $totalDiscount;
            $manualDiscountAmount = $afterPromoDiscount * ($manualDiscountPercent / 100);
            $totalDiscount += $manualDiscountAmount;
        }

        return [
            'cart' => $cartItems,
            'subtotal' => $subtotal,
            'promotion_discount' => $totalDiscount - $manualDiscountAmount,
            'manual_discount' => $manualDiscountAmount,
            'total_discount' => $totalDiscount,
            'applied_promotions' => $appliedPromotions,
        ];
    }

    /**
     * Calculate cart subtotal
     */
    private function calculateSubtotal(array $cartItems): float
    {
        return array_reduce($cartItems, function ($carry, $item) {
            return $carry + ($item['price'] * $item['qty']);
        }, 0);
    }

    /**
     * Apply percent discount
     */
    private function applyPercentDiscount(float $subtotal, Promotion $promotion): float
    {
        if ($promotion->min_purchase_amount && $subtotal < $promotion->min_purchase_amount) {
            return 0;
        }

        return $subtotal * ($promotion->discount_value / 100);
    }

    /**
     * Apply fixed discount
     */
    private function applyFixedDiscount(float $subtotal, Promotion $promotion): float
    {
        if ($promotion->min_purchase_amount && $subtotal < $promotion->min_purchase_amount) {
            return 0;
        }

        return min($promotion->discount_value, $subtotal);
    }

    /**
     * Apply buy X get Y promotion
     */
    private function applyBuyXGetY(array $cartItems, Promotion $promotion): array
    {
        $discount = 0;

        foreach ($cartItems as &$item) {
            // Check if this product is eligible
            if ($promotion->applicable_product_id && $item['id'] != $promotion->applicable_product_id) {
                continue;
            }

            // Calculate how many free items can be given
            $setsEligible = floor($item['qty'] / $promotion->buy_quantity);
            $freeItems = $setsEligible * $promotion->get_quantity;

            if ($freeItems > 0) {
                // Discount is the value of free items
                $discount += $freeItems * $item['price'];

                // Add metadata to cart item
                $item['free_items'] = $freeItems;
                $item['buy_x_get_y_applied'] = true;
            }
        }

        return [
            'cart' => $cartItems,
            'discount' => $discount,
        ];
    }

    /**
     * Apply minimum purchase discount
     */
    private function applyMinPurchase(float $subtotal, Promotion $promotion): float
    {
        if ($subtotal < $promotion->min_purchase_amount) {
            return 0;
        }

        return $promotion->discount_value;
    }

    /**
     * Calculate final amount with tax
     */
    public function calculateFinalAmount(float $subtotal, float $discount, float $taxRate): array
    {
        $afterDiscount = $subtotal - $discount;
        $taxAmount = $afterDiscount * ($taxRate / 100);
        $totalAmount = $afterDiscount + $taxAmount;

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'after_discount' => $afterDiscount,
            'tax' => $taxAmount,
            'total' => $totalAmount,
        ];
    }
}
