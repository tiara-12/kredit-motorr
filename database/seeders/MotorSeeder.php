<?php

namespace Database\Seeders;

use App\Models\JenisMotor;
use App\Models\Motor;
use Illuminate\Database\Seeder;

class MotorSeeder extends Seeder
{
    public function run(): void
    {
        $jenisSkuter = JenisMotor::where('jenis','skuter')->first();
        $jenisBebek  = JenisMotor::where('jenis','bebek')->first();
        $jenisNaked  = JenisMotor::where('jenis','naked_sport')->first();
        $jenisSport  = JenisMotor::where('jenis','sport_bike')->first();

        $motorList = [
            [
                'nama_motor'      => 'Honda Vario 160',
                'id_jenis'        => $jenisSkuter->id,
                'harga_jual'      => 26500000,
                'deskripsi_motor' => 'Motor skuter matik premium dengan mesin 160cc ESP terbaru. Desain sporty dan fitur lengkap untuk mobilitas harian.',
                'warna'           => 'Pearl Nightstar Black',
                'kapasitas_mesin' => '160cc',
                'tahun_produksi'  => '2024',
                'stok'            => 15,
                'foto_1'          => 'motor/vario-160.png',
                'foto_2'          => 'motor/vario-160-2.png',
                'foto_3'          => 'motor/vario-160-3.png',
            ],
            [
                'nama_motor'      => 'Yamaha NMAX 160',
                'id_jenis'        => $jenisSkuter->id,
                'harga_jual'      => 31500000,
                'deskripsi_motor' => 'Skuter premium with 160cc Blue Core engine. Pilihan utama untuk commuter premium.',
                'warna'           => 'Matte Blue',
                'kapasitas_mesin' => '160cc',
                'tahun_produksi'  => '2024',
                'stok'            => 10,
                'foto_1'          => 'motor/nmax-160.png',
            ],
            [
                'nama_motor'      => 'Honda BeAT 110',
                'id_jenis'        => $jenisSkuter->id,
                'harga_jual'      => 18500000,
                'deskripsi_motor' => 'Skuter terlaris Indonesia. Irit BBM, ringan, dan mudah dikendarai.',
                'warna'           => 'Candy Jazzy Blue',
                'kapasitas_mesin' => '110cc',
                'tahun_produksi'  => '2024',
                'stok'            => 25,
                'foto_1'          => 'motor/beat.png',
            ],
            [
                'nama_motor'      => 'Yamaha Jupiter MX',
                'id_jenis'        => $jenisBebek->id,
                'harga_jual'      => 21000000,
                'deskripsi_motor' => 'Motor bebek sporty dengan performa tinggi dan konsumsi BBM irit.',
                'warna'           => 'Racing Blue',
                'kapasitas_mesin' => '150cc',
                'tahun_produksi'  => '2023',
                'stok'            => 8,
                'foto_1'          => 'motor/yamaha-jupiter.png',
            ],
            [
                'nama_motor'      => 'Honda CB150R',
                'id_jenis'        => $jenisNaked->id,
                'harga_jual'      => 32000000,
                'deskripsi_motor' => 'Naked sport dengan desain agresif and mesin 150cc PGM-FI bertenaga. Sangat gesit untuk jalanan perkotaan.',
                'warna'           => 'Stallion Black',
                'kapasitas_mesin' => '150cc',
                'tahun_produksi'  => '2024',
                'stok'            => 8,
                'foto_1'          => 'motor/honda-cb150r.png',
            ],
            [
                'nama_motor'      => 'Honda CBR150R',
                'id_jenis'        => $jenisSport->id,
                'harga_jual'      => 37500000,
                'deskripsi_motor' => 'Motor sport full fairing dengan DNA balap. Performa agresif dan handling yang presisi.',
                'warna'           => 'Victory Red Black',
                'kapasitas_mesin' => '150cc',
                'tahun_produksi'  => '2024',
                'stok'            => 6,
                'foto_1'          => 'motor/honda-cbr150r.png',
            ],
            [
                'nama_motor'      => 'Yamaha R15',
                'id_jenis'        => $jenisSport->id,
                'harga_jual'      => 38000000,
                'deskripsi_motor' => 'Motor sport full fairing dengan teknologi MotoGP. Delta Box frame, VVA technology.',
                'warna'           => 'Racing Blue',
                'kapasitas_mesin' => '155cc',
                'tahun_produksi'  => '2024',
                'stok'            => 5,
                'foto_1'          => 'motor/yamaha-r15.png',
            ],
        ];

        foreach ($motorList as $m) {
            Motor::updateOrCreate(['nama_motor' => $m['nama_motor']], $m);
        }
    }
}
