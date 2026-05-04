<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanKredit extends Model
{
    protected $table = 'pengajuan_kredit';

    protected $fillable = [
        'tanggal_pengajuan','id_pelanggan','id_motor','harga_cash','dp',
        'id_jenis_cicilan','harga_kredit','id_asuransi',
        'biaya_asuransi_per_bulan','cicilan_per_bulan',
        'url_kk','url_ktp','url_npwp','url_slip_gaji','url_foto',
        'status_pengajuan','keterangan_status',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class, 'id_motor');
    }

    public function jenisCicilan(): BelongsTo
    {
        return $this->belongsTo(JenisCicilan::class, 'id_jenis_cicilan');
    }

    public function asuransi(): BelongsTo
    {
        return $this->belongsTo(Asuransi::class, 'id_asuransi');
    }

    public function kredit(): HasOne
    {
        return $this->hasOne(Kredit::class, 'id_pengajuan');
    }

    public static function statusLabel(): array
    {
        return [
            'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
            'diproses'            => 'Diproses',
            'dibatalkan_pembeli'  => 'Dibatalkan Pembeli',
            'dibatalkan_penjual'  => 'Dibatalkan Penjual',
            'bermasalah'          => 'Bermasalah',
            'diterima'            => 'Diterima',
        ];
    }

    public static function statusColor(): array
    {
        return [
            'menunggu_konfirmasi' => 'yellow',
            'diproses'            => 'blue',
            'dibatalkan_pembeli'  => 'gray',
            'dibatalkan_penjual'  => 'red',
            'bermasalah'          => 'orange',
            'diterima'            => 'green',
        ];
    }
}
