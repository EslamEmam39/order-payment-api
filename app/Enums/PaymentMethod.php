<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case Paypal     = 'paypal';
    case Stripe     = 'stripe';

    public function label(): string
    {
        return str($this->value)
            ->replace('_', ' ')
            ->title()
            ->toString();
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
