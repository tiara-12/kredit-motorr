<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kredit extends Model
{
    protected $table = 'kredit';

    protected $fillable = [
        'id_pengajuan','id_metode_pembayaran',
        'tanggal_mulai','tanggal_selesai',
        'sisa_kredit','status_kredit','keterangan_status',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(PengajuanKredit::class, 'id_pengajuan');
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode_pembayaran');
    }

    public function angsuran(): HasMany
    {
        return $this->hasMany(Angsuran::class, 'id_kredit');
    }

    public function pengiriman(): HasOne
    {
        return $this->hasOne(Pengiriman::class, 'id_kredit');
    }

    public static function statusColor(): array
    {
        return [
            'dicicil' => 'blue',
            'macet'   => 'red',
            'lunas'   => 'green',
        ];
    }
}
