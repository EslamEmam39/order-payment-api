<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';

    case Successful = 'successful';

    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Successful => 'Successful',
            self::Failed => 'Failed',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
