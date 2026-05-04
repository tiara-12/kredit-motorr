<?php

namespace App\Enums;

enum StatusKredit: string
{
    case DICICIL = 'dicicil';
    case MACET = 'macet';
    case LUNAS = 'lunas';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
