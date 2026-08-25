<?php

namespace App\Enums;

enum CouponType: string
{
    case Fixed = 'fixed';
    case Percentage = 'percentage';

    public function calculate(float $subtotal, float $value, ?float $maxDiscount = null): float
    {
        $discount = match ($this) {
            self::Fixed      => $value,
            self::Percentage => $subtotal * ($value / 100),
        };

        if ($maxDiscount !== null) {
            $discount = min($discount, $maxDiscount);
        }

        return round(min($discount, $subtotal), 2);
    }

    public function label(): string
    {
        return match ($this) {
            self::Fixed      => 'Fixed Amount',
            self::Percentage => 'Percentage',
        };
    }
}