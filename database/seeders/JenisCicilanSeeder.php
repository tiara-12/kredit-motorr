<?php

namespace Database\Seeders;

use App\Models\JenisCicilan;
use Illuminate\Database\Seeder;

class JenisCicilanSeeder extends Seeder
{
    public function run(): void
    {
        $cicilanList = [
            ['lama_cicilan' => 6,  'margin_kredit' => 5.0],
            ['lama_cicilan' => 12, 'margin_kredit' => 8.5],
            ['lama_cicilan' => 18, 'margin_kredit' => 10.0],
            ['lama_cicilan' => 24, 'margin_kredit' => 12.0],
            ['lama_cicilan' => 36, 'margin_kredit' => 15.0],
            ['lama_cicilan' => 48, 'margin_kredit' => 18.0],
        ];

        foreach ($cicilanList as $c) {
            JenisCicilan::firstOrCreate(['lama_cicilan' => $c['lama_cicilan']], $c);
        }
    }
}
