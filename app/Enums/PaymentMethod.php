<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Aba            = 'aba';
    case Acleda          = 'acleda';
    case Visa            = 'visa';
    case Mastercard      = 'mastercard';
    case CashOnDelivery  = 'cash_on_delivery';

    public function label(): string
    {
        return match ($this) {
            self::Aba           => 'ABA',
            self::Acleda        => 'ACLEDA',
            self::Visa          => 'Visa',
            self::Mastercard    => 'Mastercard',
            self::CashOnDelivery => 'Cash on Delivery',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}