<?php

namespace Database\Seeders;

use App\Models\JenisMotor;
use Illuminate\Database\Seeder;

class JenisMotorSeeder extends Seeder
{
    public function run(): void
    {
        $jenisMotors = [
            ['jenis' => 'bebek',       'deskripsi_jenis' => 'Motor bebek matic/manual ekonomis'],
            ['jenis' => 'skuter',      'deskripsi_jenis' => 'Skuter praktis untuk harian'],
            ['jenis' => 'naked_sport', 'deskripsi_jenis' => 'Motor sport tanpa fairing'],
            ['jenis' => 'sport_bike',  'deskripsi_jenis' => 'Motor sport full fairing'],
            ['jenis' => 'cruiser',     'deskripsi_jenis' => 'Motor cruiser gaya klasik'],
            ['jenis' => 'sport_touring','deskripsi_jenis'=> 'Motor touring jarak jauh'],
        ];

        foreach ($jenisMotors as $jm) {
            JenisMotor::firstOrCreate(['jenis' => $jm['jenis']], $jm);
        }
    }
}
