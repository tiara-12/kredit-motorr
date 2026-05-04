<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengiriman extends Model
{
    protected $table = 'pengiriman';

    protected $fillable = [
        'id_kredit','no_invoice','tanggal_kirim','tanggal_tiba',
        'status_kirim','nama_kurir','telepon_kurir','bukti_foto','keterangan',
        'id_user_kurir',
    ];

    protected $casts = [
        'tanggal_kirim' => 'datetime',
        'tanggal_tiba'  => 'datetime',
    ];

    public function kredit(): BelongsTo
    {
        return $this->belongsTo(Kredit::class, 'id_kredit');
    }

    public function kurir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_kurir');
    }
}
