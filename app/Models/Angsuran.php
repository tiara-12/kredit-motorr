<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Angsuran extends Model
{
    protected $table = 'angsuran';

    protected $fillable = [
        'id_kredit','id_metode_pembayaran','tanggal_bayar','angsuran_ke','total_bayar','keterangan',
        'payment_method', 'midtrans_id', 'biller_code', 'bill_key'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    public function kredit(): BelongsTo
    {
        return $this->belongsTo(Kredit::class, 'id_kredit');
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class, 'id_metode_pembayaran');
    }
}
