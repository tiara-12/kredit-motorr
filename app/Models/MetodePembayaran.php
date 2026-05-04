<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';

    protected $fillable = [
        'metode_pembayaran','tempat_bayar','url_logo',
    ];

    public function kredit(): HasMany
    {
        return $this->hasMany(Kredit::class, 'id_metode_pembayaran');
    }
}
