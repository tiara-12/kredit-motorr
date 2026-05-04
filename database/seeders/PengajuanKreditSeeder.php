<?php

namespace Database\Seeders;

use App\Models\Angsuran;
use App\Models\Asuransi;
use App\Models\JenisCicilan;
use App\Models\Kredit;
use App\Models\MetodePembayaran;
use App\Models\Motor;
use App\Models\Pelanggan;
use App\Models\PengajuanKredit;
use App\Models\Pengiriman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PengajuanKreditSeeder extends Seeder
{
    public function run(): void
    {
        $motor1   = Motor::where('nama_motor', 'Honda Vario 160')->first();
        $motor2   = Motor::where('nama_motor', 'Yamaha R15')->first();
        $cicilan1 = JenisCicilan::where('lama_cicilan', 24)->first();
        $cicilan2 = JenisCicilan::where('lama_cicilan', 36)->first();
        $asuransi = Asuransi::first();
        $metode   = MetodePembayaran::where('metode_pembayaran', 'BCA VA')->first();
        $p1       = Pelanggan::where('email', 'andi@gmail.com')->first();
        $p2       = Pelanggan::where('email', 'siti@gmail.com')->first();
        $p3       = Pelanggan::where('email', 'budi@gmail.com')->first();

        if ($p1 && $motor1 && $cicilan1 && $asuransi) {
            $hargaCash   = $motor1->harga_jual;
            $dp          = 5000000;
            $pokok       = $hargaCash - $dp;
            $hargaKredit = $pokok * (1 + $cicilan1->margin_kredit / 100);
            $cicBulan    = $hargaKredit / $cicilan1->lama_cicilan;
            $asurBulan   = ($hargaCash * $asuransi->margin_asuransi / 100) / $cicilan1->lama_cicilan;

            $pengajuan1 = PengajuanKredit::firstOrCreate(
                ['id_pelanggan' => $p1->id, 'id_motor' => $motor1->id],
                [
                    'tanggal_pengajuan'        => now()->subMonths(3)->toDateString(),
                    'harga_cash'               => $hargaCash,
                    'dp'                       => $dp,
                    'id_jenis_cicilan'         => $cicilan1->id,
                    'harga_kredit'             => $hargaKredit,
                    'id_asuransi'              => $asuransi->id,
                    'biaya_asuransi_per_bulan' => $asurBulan,
                    'cicilan_per_bulan'        => $cicBulan,
                    'status_pengajuan'         => 'diterima',
                ]
            );

            if (!$pengajuan1->kredit) {
                $kredit1 = Kredit::create([
                    'id_pengajuan'         => $pengajuan1->id,
                    'id_metode_pembayaran' => $metode->id,
                    'tanggal_mulai'        => now()->subMonths(3)->toDateString(),
                    'tanggal_selesai'      => now()->addMonths(21)->toDateString(),
                    'sisa_kredit'          => $hargaKredit - ($cicBulan * 3),
                    'status_kredit'        => 'dicicil',
                ]);

                for ($i = 1; $i <= 3; $i++) {
                    Angsuran::create([
                        'id_kredit'            => $kredit1->id,
                        'id_metode_pembayaran' => $kredit1->id_metode_pembayaran,
                        'tanggal_bayar'        => now()->subMonths(3 - $i + 1)->toDateString(),
                        'angsuran_ke'          => $i,
                        'total_bayar'          => $cicBulan + $asurBulan,
                        'keterangan'           => 'Pembayaran angsuran ke-' . $i,
                    ]);
                }

                $kurirUser = User::where('role', 'kurir')->first();

                Pengiriman::create([
                    'id_kredit'     => $kredit1->id,
                    'no_invoice'    => 'INV-' . date('Ymd') . '-001',
                    'tanggal_kirim' => now()->subMonths(3)->addDays(2),
                    'tanggal_tiba'  => now()->subMonths(3)->addDays(4),
                    'status_kirim'  => 'tiba',
                    'id_user_kurir' => $kurirUser?->id,
                    'nama_kurir'    => $kurirUser?->name,
                    'telepon_kurir' => $kurirUser?->phone,
                    'keterangan'    => 'Motor telah diterima pelanggan dalam kondisi baik.',
                ]);
            }
        }

        if ($p2 && $motor2 && $cicilan2 && $asuransi) {
            $hargaCash2   = $motor2->harga_jual;
            $dp2          = 7000000;
            $pokok2       = $hargaCash2 - $dp2;
            $hargaKredit2 = $pokok2 * (1 + $cicilan2->margin_kredit / 100);
            $cicBulan2    = $hargaKredit2 / $cicilan2->lama_cicilan;
            $asurBulan2   = ($hargaCash2 * $asuransi->margin_asuransi / 100) / $cicilan2->lama_cicilan;

            PengajuanKredit::firstOrCreate(
                ['id_pelanggan' => $p2->id, 'id_motor' => $motor2->id],
                [
                    'tanggal_pengajuan'        => now()->subDays(2)->toDateString(),
                    'harga_cash'               => $hargaCash2,
                    'dp'                       => $dp2,
                    'id_jenis_cicilan'         => $cicilan2->id,
                    'harga_kredit'             => $hargaKredit2,
                    'id_asuransi'              => $asuransi->id,
                    'biaya_asuransi_per_bulan' => $asurBulan2,
                    'cicilan_per_bulan'        => $cicBulan2,
                    'status_pengajuan'         => 'menunggu_konfirmasi',
                ]
            );
        }

        if ($p3) {
            $m3     = Motor::where('nama_motor','Honda CB150R')->first();
            $c3     = JenisCicilan::where('lama_cicilan', 18)->first();
            if ($m3 && $c3) {
                $hc3 = $m3->harga_jual;
                $dp3 = 6000000;
                $pk3 = $hc3 - $dp3;
                $hk3 = $pk3 * (1 + $c3->margin_kredit / 100);
                PengajuanKredit::firstOrCreate(
                    ['id_pelanggan' => $p3->id, 'id_motor' => $m3->id],
                    [
                        'tanggal_pengajuan'        => now()->subDays(5)->toDateString(),
                        'harga_cash'               => $hc3,
                        'dp'                       => $dp3,
                        'id_jenis_cicilan'         => $c3->id,
                        'harga_kredit'             => $hk3,
                        'id_asuransi'              => $asuransi->id,
                        'biaya_asuransi_per_bulan' => ($hc3 * $asuransi->margin_asuransi / 100) / $c3->lama_cicilan,
                        'cicilan_per_bulan'        => $hk3 / $c3->lama_cicilan,
                        'status_pengajuan'         => 'diproses',
                        'keterangan_status'        => 'Sedang verifikasi dokumen KTP dan slip gaji.',
                    ]
                );
            }
        }

        if ($p4 = Pelanggan::where('email', 'dewi@gmail.com')->first()) {
            $m4 = Motor::where('nama_motor', 'Yamaha R15')->first();
            $c4 = JenisCicilan::where('lama_cicilan', 6)->first();
            
            if ($m4 && $c4) {
                $hc4 = $m4->harga_jual;
                $dp4 = 8000000;
                $pk4 = $hc4 - $dp4;
                $hk4 = $pk4 * (1 + $c4->margin_kredit / 100);
                $cb4 = $hk4 / $c4->lama_cicilan;
                $ab4 = ($hc4 * $asuransi->margin_asuransi / 100) / $c4->lama_cicilan;

                $pengajuan4 = PengajuanKredit::firstOrCreate(
                    ['id_pelanggan' => $p4->id, 'id_motor' => $m4->id],
                    [
                        'tanggal_pengajuan'        => now()->subMonths(7)->toDateString(),
                        'harga_cash'               => $hc4,
                        'dp'                       => $dp4,
                        'id_jenis_cicilan'         => $c4->id,
                        'harga_kredit'             => $hk4,
                        'id_asuransi'              => $asuransi->id,
                        'biaya_asuransi_per_bulan' => $ab4,
                        'cicilan_per_bulan'        => $cb4,
                        'status_pengajuan'         => 'diterima',
                    ]
                );

                if (!$pengajuan4->kredit) {
                    $kredit4 = Kredit::create([
                        'id_pengajuan'         => $pengajuan4->id,
                        'id_metode_pembayaran' => $metode->id,
                        'tanggal_mulai'        => now()->subMonths(7)->toDateString(),
                        'tanggal_selesai'      => now()->subMonths(1)->toDateString(),
                        'sisa_kredit'          => 0,
                        'status_kredit'        => 'lunas',
                    ]);

                    for ($i = 1; $i <= 6; $i++) {
                        Angsuran::create([
                            'id_kredit'            => $kredit4->id,
                            'id_metode_pembayaran' => $metode->id,
                            'tanggal_bayar'        => now()->subMonths(7 - $i + 1)->toDateString(),
                            'angsuran_ke'          => $i,
                            'total_bayar'          => $cb4 + $ab4,
                            'keterangan'           => 'Pembayaran angsuran ke-' . $i,
                        ]);
                    }
                }
            }
        }

        if ($p5 = Pelanggan::where('email', 'reza@gmail.com')->first()) {
            $m5 = Motor::where('nama_motor', 'Honda CB150R')->first();
            $c5 = JenisCicilan::where('lama_cicilan', 12)->first();
            
            if ($m5 && $c5) {
                $hc5 = $m5->harga_jual;
                $dp5 = 5000000;
                $pk5 = $hc5 - $dp5;
                $hk5 = $pk5 * (1 + $c5->margin_kredit / 100);
                $cb5 = $hk5 / $c5->lama_cicilan;
                $ab5 = ($hc5 * $asuransi->margin_asuransi / 100) / $c5->lama_cicilan;

                $pengajuan5 = PengajuanKredit::firstOrCreate(
                    ['id_pelanggan' => $p5->id, 'id_motor' => $m5->id],
                    [
                        'tanggal_pengajuan'        => now()->subMonths(3)->toDateString(),
                        'harga_cash'               => $hc5,
                        'dp'                       => $dp5,
                        'id_jenis_cicilan'         => $c5->id,
                        'harga_kredit'             => $hk5,
                        'id_asuransi'              => $asuransi->id,
                        'biaya_asuransi_per_bulan' => $ab5,
                        'cicilan_per_bulan'        => $cb5,
                        'status_pengajuan'         => 'diterima',
                    ]
                );

                if (!$pengajuan5->kredit) {
                    $kredit5 = Kredit::create([
                        'id_pengajuan'         => $pengajuan5->id,
                        'id_metode_pembayaran' => $metode->id,
                        'tanggal_mulai'        => now()->subMonths(3)->toDateString(),
                        'tanggal_selesai'      => now()->addMonths(9)->toDateString(),
                        'sisa_kredit'          => $hk5 - ($cb5 * 2),
                        'status_kredit'        => 'dicicil',
                    ]);

                    for ($i = 1; $i <= 2; $i++) {
                        Angsuran::create([
                            'id_kredit'            => $kredit5->id,
                            'id_metode_pembayaran' => $metode->id,
                            'tanggal_bayar'        => now()->subMonths(3 - $i + 1)->toDateString(),
                            'angsuran_ke'          => $i,
                            'total_bayar'          => $cb5 + $ab5,
                            'keterangan'           => 'Pembayaran angsuran ke-' . $i,
                        ]);
                    }
                }
            }
        }
    }
}
