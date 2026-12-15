<?php

namespace App\Enums;

/**
 * Kind of vehicle on a route. The values are GTFS `route_type` codes the PID feed uses.
 */
enum Vehicle: int
{
    case TRAM = 0;

    case METRO = 1;

    case TRAIN = 2;

    case BUS = 3;

    case FERRY = 4;

    case FUNICULAR = 7;

    case TROLLEYBUS = 11;

    public function label(): string
    {
        return match($this) {
            self::TRAM => 'Tramvaj',
            self::METRO => 'Metro',
            self::TRAIN => 'Vlak',
            self::BUS => 'Autobus',
            self::FERRY => 'Přívoz',
            self::FUNICULAR => 'Lanovka',
            self::TROLLEYBUS => 'Trolejbus',
        };
    }
}
