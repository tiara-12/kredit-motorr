<?php

namespace App\Enums;

enum StatusPengajuan: string
{
    case MENUNGGU_KONFIRMASI = 'menunggu_konfirmasi';
    case DIPROSES = 'diproses';
    case DIBATALKAN_PEMBELI = 'dibatalkan_pembeli';
    case DIBATALKAN_PENJUAL = 'dibatalkan_penjual';
    case BERMASALAH = 'bermasalah';
    case DITERIMA = 'diterima';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
