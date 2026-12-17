<?php

namespace App\Models;

use App\Enums\Vehicle;
use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use DateTimeImmutable;

class TransportRoute extends Model
{
    public static string $table = 'routes';

    /** route_id from the PID GTFS feed (routes.txt), ex. `L991` for metro A. Unique. */
    #[Orm] public string $gtfs_id;

    /** The public-facing name: `A`, `22`, `135`, `S1` etc. */
    #[Orm] public string $short_name;

    /**
     * The route's ends and main stops, ex. `Nemocnice Motol - Petřiny - Skalka - Depo Hostivař`.
     *
     * Some stations in the API have none defined, hence the nullable.
     */
    #[Orm] public ?string $long_name;

    #[Orm] public Vehicle $type;

    /**
     * Line color from the feed as hex without `#`, ex. `00A562`
     *
     * Used for drawing the line on the map.
     */
    #[Orm] public string $color;

    #[Orm] public DateTimeImmutable $created_at;

    /** @return RouteStop[] */
    #[HasChildren(RouteStop::class, 'route_id')]
    public function routeStops(): array
    {
        return $this->getRelated('routeStops');
    }

    /**
     * Stops this line serves, in order. Goes through the route_stops pivot:
     * one query for the pivot rows, one IN query for their stops.
     *
     * @return Stop[]
     */
    public function stops(): array
    {
        $routeStops = RouteStop::select(
            where: 'route_id = ?',
            orderBy: 'position',
            bindings: [$this->id],
            with: ['stop'],
        );

        $stops = [];
        foreach($routeStops as $routeStop) {
            $stops[] = $routeStop->stop();
        }

        return $stops;
    }
}
