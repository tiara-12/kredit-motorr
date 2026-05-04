<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $pelangganList = [
            [
                'nama_pelanggan' => 'Andi Susanto',
                'email'          => 'andi@gmail.com',
                'no_telp'        => '081234567890',
                'alamat_1'       => 'Jl. Sudirman No. 123',
                'kota_1'         => 'Jakarta Selatan',
                'provinsi_1'     => 'DKI Jakarta',
                'kodepos_1'      => '12190',
            ],
            [
                'nama_pelanggan' => 'Siti Rahayu',
                'email'          => 'siti@gmail.com',
                'no_telp'        => '082345678901',
                'alamat_1'       => 'Jl. Gatot Subroto No. 45',
                'kota_1'         => 'Bandung',
                'provinsi_1'     => 'Jawa Barat',
                'kodepos_1'      => '40262',
            ],
            [
                'nama_pelanggan' => 'Budi Hartono',
                'email'          => 'budi@gmail.com',
                'no_telp'        => '083456789012',
                'alamat_1'       => 'Jl. Pemuda No. 78',
                'kota_1'         => 'Surabaya',
                'provinsi_1'     => 'Jawa Timur',
                'kodepos_1'      => '60271',
            ],
            [
                'nama_pelanggan' => 'Dewi Anggraini',
                'email'          => 'dewi@gmail.com',
                'no_telp'        => '084567890123',
                'alamat_1'       => 'Jl. Malioboro No. 22',
                'kota_1'         => 'Yogyakarta',
                'provinsi_1'     => 'DIY',
                'kodepos_1'      => '55213',
            ],
            [
                'nama_pelanggan' => 'Reza Firmansyah',
                'email'          => 'reza@gmail.com',
                'no_telp'        => '085678901234',
                'alamat_1'       => 'Jl. Imam Bonjol No. 55',
                'kota_1'         => 'Semarang',
                'provinsi_1'     => 'Jawa Tengah',
                'kodepos_1'      => '50132',
            ],
        ];

        foreach ($pelangganList as $p) {
            Pelanggan::updateOrCreate(
                ['email' => $p['email']],
                array_merge($p, ['password' => bcrypt('password')])
            );
        }
    }
}
