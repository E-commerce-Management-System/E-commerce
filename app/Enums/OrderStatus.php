<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending    = 'pending';
    case Paid       = 'paid';
    case Processing = 'processing';
    case Shipping   = 'shipping';
    case Delivered  = 'delivered';
    case Cancelled  = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending    => 'Pending',
            self::Paid       => 'Paid',
            self::Processing => 'Processing',
            self::Shipping   => 'Shipping',
            self::Delivered  => 'Delivered',
            self::Cancelled  => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending    => 'gray',
            self::Paid       => 'blue',
            self::Processing => 'yellow',
            self::Shipping   => 'purple',
            self::Delivered  => 'green',
            self::Cancelled  => 'red',
        };
    }

    /**
     * Status ណាខ្លះដែលអនុញ្ញាតឱ្យប្តូរទៅ Status បច្ចុប្បន្ន
     */
    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Pending    => in_array($next, [self::Paid, self::Cancelled]),
            self::Paid       => in_array($next, [self::Processing, self::Cancelled]),
            self::Processing => in_array($next, [self::Shipping, self::Cancelled]),
            self::Shipping   => in_array($next, [self::Delivered]),
            self::Delivered, self::Cancelled => false,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}