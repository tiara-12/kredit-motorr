<?php

namespace Database\Seeders;

use App\Models\MetodePembayaran;
use Illuminate\Database\Seeder;

class MetodePembayaranSeeder extends Seeder
{
    public function run(): void
    {
        $metodes = [
            ['metode_pembayaran' => 'CASH',    'tempat_bayar' => 'Kantor RidePay', 'url_logo' => '/images/payments/cash.svg'],
            ['metode_pembayaran' => 'QRIS',    'tempat_bayar' => 'GoPay/OVO/Dana', 'url_logo' => '/images/payments/qris.svg'],
            ['metode_pembayaran' => 'GoPay',   'tempat_bayar' => 'GoPay',          'url_logo' => '/images/payments/gopay.svg'],
            ['metode_pembayaran' => 'BCA VA',  'tempat_bayar' => 'Bank BCA',       'url_logo' => '/images/payments/bca.svg'],
            ['metode_pembayaran' => 'BRI VA',  'tempat_bayar' => 'Bank BRI',       'url_logo' => '/images/payments/bri.svg'],
            ['metode_pembayaran' => 'BNI VA',  'tempat_bayar' => 'Bank BNI',       'url_logo' => '/images/payments/bni.svg'],
            ['metode_pembayaran' => 'Mandiri', 'tempat_bayar' => 'Bank Mandiri',   'url_logo' => '/images/payments/mandiri.svg'],
        ];

        foreach ($metodes as $m) {
            MetodePembayaran::updateOrCreate(
                ['metode_pembayaran' => $m['metode_pembayaran']],
                [
                    'tempat_bayar' => $m['tempat_bayar'],
                    'url_logo' => $m['url_logo'],
                ]
            );
        }
    }
}
