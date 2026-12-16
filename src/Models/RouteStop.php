<?php

namespace App\Models;

use Core\ORM\Attributes\BelongsTo;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;

/**
 * One stop on one line: the pivot row of the routes <-> stops M:N, plus where on the line it is.
 */
class RouteStop extends Model
{
    public static string $table = 'route_stops';

    #[ORM] public int $route_id;

    #[ORM] public int $stop_id;

    /** Order along the line, starting at 1. */
    #[ORM] public int $position;

    #[BelongsTo(TransportRoute::class, 'route_id')]
    public function route(): TransportRoute
    {
        return $this->getRelated('route');
    }

    #[BelongsTo(Stop::class, 'stop_id')]
    public function stop(): Stop
    {
        return $this->getRelated('stop');
    }
}
