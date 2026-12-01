<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Order;
use Illuminate\Validation\ValidationException;

class CouponService extends BaseService
{
    public function validateForSubtotal(string $code, float $subtotal, ?int $userId = null, ?string $email = null): Coupon
    {
        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])
            ->where('is_active', true)
            ->first();

        if (! $coupon) {
            throw ValidationException::withMessages(['coupon_code' => 'Invalid or inactive coupon code.']);
        }

        $now = now();
        if ($coupon->starts_at && $coupon->starts_at->isAfter($now)) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon is not active yet.']);
        }

        if ($coupon->expires_at && $coupon->expires_at->isBefore($now)) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon has expired.']);
        }

        if ($coupon->usage_limit !== null && $coupon->times_used >= $coupon->usage_limit) {
            throw ValidationException::withMessages(['coupon_code' => 'This coupon has reached its usage limit.']);
        }

        if ($subtotal < (float) $coupon->min_order_amount) {
            $min = number_format((float) $coupon->min_order_amount, 0);
            throw ValidationException::withMessages(['coupon_code' => "Minimum order amount of ₹{$min} is required for this coupon."]);
        }

        if ($coupon->per_user_limit !== null && ($userId || $email)) {
            $usedByUser = CouponUsage::where('coupon_id', $coupon->id)
                ->where(function ($q) use ($userId, $email) {
                    if ($userId) {
                        $q->where('user_id', $userId);
                    }
                    if ($email) {
                        $q->orWhere('customer_email', strtolower($email));
                    }
                })
                ->count();

            if ($usedByUser >= $coupon->per_user_limit) {
                throw ValidationException::withMessages(['coupon_code' => 'You have already used this coupon the maximum number of times.']);
            }
        }

        return $coupon;
    }

    public function calculateDiscount(Coupon $coupon, float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        $discount = $coupon->discount_type === 'fixed'
            ? (float) $coupon->discount_value
            : ($subtotal * ((float) $coupon->discount_value / 100));

        if ($coupon->max_discount_amount !== null) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }

        return round(min($discount, $subtotal), 2);
    }

    public function recordUsage(Coupon $coupon, Order $order, float $discountAmount): void
    {
        CouponUsage::create([
            'coupon_id' => $coupon->id,
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'customer_email' => strtolower($order->customer_email),
            'discount_amount' => $discountAmount,
        ]);

        $coupon->increment('times_used');
    }
}
