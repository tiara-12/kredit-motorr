<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Motor extends Model
{
    protected $table = 'motor';

    protected $fillable = [
        'nama_motor','id_jenis','harga_jual','deskripsi_motor',
        'warna','kapasitas_mesin','tahun_produksi',
        'foto_1','foto_2','foto_3','stok',
    ];

    public function jenisMotor(): BelongsTo
    {
        return $this->belongsTo(JenisMotor::class, 'id_jenis');
    }

    public function pengajuanKredit(): HasMany
    {
        return $this->hasMany(PengajuanKredit::class, 'id_motor');
    }

    public function getHargaJualFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_jual, 0, ',', '.');
    }
}
