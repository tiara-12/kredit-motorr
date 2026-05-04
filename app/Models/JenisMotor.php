<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisMotor extends Model
{
    protected $table = 'jenis_motor';

    protected $fillable = ['jenis','deskripsi_jenis','image_url'];

    public function motor(): HasMany
    {
        return $this->hasMany(Motor::class, 'id_jenis');
    }

    public static function labelList(): array
    {
        return [
            'bebek'           => 'Bebek',
            'skuter'          => 'Skuter',
            'dual_sport'      => 'Dual Sport',
            'naked_sport'     => 'Naked Sport',
            'sport_bike'      => 'Sport Bike',
            'retro'           => 'Retro',
            'cruiser'         => 'Cruiser',
            'sport_touring'   => 'Sport Touring',
            'dirt_bike'       => 'Dirt Bike',
            'motocross'       => 'Motocross',
            'scrambler'       => 'Scrambler',
            'atv'             => 'ATV',
            'motor_adventure' => 'Motor Adventure',
            'lainnya'         => 'Lainnya',
        ];
    }
}
