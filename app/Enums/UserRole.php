<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case MARKETING = 'marketing';
    case CEO = 'ceo';
    case KURIR = 'kurir';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
