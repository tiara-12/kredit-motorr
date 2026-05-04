<?php

namespace App\Enums;

enum JenisMotor: string
{
    case BEBEK = 'bebek';
    case SKUTER = 'skuter';
    case DUAL_SPORT = 'dual_sport';
    case NAKED_SPORT = 'naked_sport';
    case SPORT_BIKE = 'sport_bike';
    case RETRO = 'retro';
    case CRUISER = 'cruiser';
    case SPORT_TOURING = 'sport_touring';
    case DIRT_BIKE = 'dirt_bike';
    case MOTOCROSS = 'motocross';
    case SCRAMBLER = 'scrambler';
    case ATV = 'atv';
    case MOTOR_ADVENTURE = 'motor_adventure';
    case LAINNYA = 'lainnya';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
