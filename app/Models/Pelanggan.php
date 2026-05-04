<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Authenticatable
{
    use Notifiable;

    protected $table = 'pelanggan';

    protected $fillable = [
        'nama_pelanggan',
        'email',
        'password',
        'no_telp',
        'alamat_1',
        'kota_1',
        'provinsi_1',
        'kodepos_1',
        'alamat_2',
        'kota_2',
        'provinsi_2',
        'kodepos_2',
        'alamat_3',
        'kota_3',
        'provinsi_3',
        'kodepos_3',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pengajuanKredit(): HasMany
    {
        return $this->hasMany(PengajuanKredit::class, 'id_pelanggan');
    }
}
