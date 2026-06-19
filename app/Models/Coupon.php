<?php

namespace App\Models;

use App\Core\Model;

class Coupon extends Model
{
    protected string $table = 'coupons';

    public function validate(string $code, float $subtotal): ?array
    {
        $coupon = $this->db->fetch(
            "SELECT * FROM coupons WHERE code = ? AND status = 1 
             AND (starts_at IS NULL OR starts_at <= NOW()) 
             AND (expires_at IS NULL OR expires_at > NOW())",
            [strtoupper($code)]
        );

        if (!$coupon) return null;
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) return null;
        if ($subtotal < $coupon['min_order_amount']) return null;

        $discount = $coupon['type'] === 'percentage'
            ? $subtotal * ($coupon['value'] / 100)
            : $coupon['value'];

        if ($coupon['max_discount']) {
            $discount = min($discount, $coupon['max_discount']);
        }

        $coupon['calculated_discount'] = $discount;
        return $coupon;
    }
}
