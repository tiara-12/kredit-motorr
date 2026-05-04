<?php

namespace Database\Seeders;

use App\Models\Asuransi;
use Illuminate\Database\Seeder;

class AsuransiSeeder extends Seeder
{
    public function run(): void
    {
        $asuransiList = [
            ['nama_perusahaan' => 'Asuransi Jasindo',  'nama_asuransi' => 'Asuransi Kendaraan Standar', 'margin_asuransi' => 1.5, 'no_rekening' => '00123456789'],
            ['nama_perusahaan' => 'Asuransi Adira',    'nama_asuransi' => 'Asuransi Motor Komprehensif','margin_asuransi' => 2.0, 'no_rekening' => '09876543210'],
            ['nama_perusahaan' => 'Asuransi Wahana',   'nama_asuransi' => 'Asuransi Motor TLO',         'margin_asuransi' => 0.8, 'no_rekening' => '11223344556'],
        ];

        foreach ($asuransiList as $a) {
            Asuransi::updateOrCreate(['nama_perusahaan' => $a['nama_perusahaan']], $a);
        }
    }
}
