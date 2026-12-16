<?php

namespace App\Models;

use App\Enums\Vehicle;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use DateTimeImmutable;

class TransportRoute extends Model
{
    public static string $table = 'routes';

    /** route_id from the PID GTFS feed (routes.txt), ex. `L991` for metro A. Unique. */
    #[ORM] public string $gtfs_id;

    /** The public-facing name: `A`, `22`, `135`, `S1` etc. */
    #[ORM] public string $short_name;

    /**
     * The route's ends and main stops, ex. `Nemocnice Motol - Petřiny - Skalka - Depo Hostivař`.
     *
     * Some stations in the API have none defined, hence the nullable.
     */
    #[ORM] public ?string $long_name;

    #[ORM] public Vehicle $type;

    /**
     * Line color from the feed as hex without `#`, ex. `00A562`
     *
     * Used for drawing the line on the map.
     */
    #[ORM] public string $color;

    #[ORM] public DateTimeImmutable $created_at;
}
