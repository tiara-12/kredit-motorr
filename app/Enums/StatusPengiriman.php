<?php

namespace App\Enums;

enum StatusPengiriman: string
{
    case SEDANG_DIKIRIM = 'sedang_dikirim';
    case TIBA = 'tiba';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
