<?php

namespace App\Enums;

enum CouponType: string
{
    case Fixed      = 'fixed';
    case Percentage = 'percentage';

    public function label(): string
    {
        return match ($this) {
            self::Fixed      => 'Fixed Amount',
            self::Percentage => 'Percentage',
        };
    }

    /**
     * គណនាតម្លៃបញ្ចុះតម្លៃ
     */
    public function calculate(float $amount, float $value): float
    {
        return match ($this) {
            self::Fixed      => min($value, $amount),
            self::Percentage => round($amount * ($value / 100), 2),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}