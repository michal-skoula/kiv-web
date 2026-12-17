<?php

namespace App\Models;

use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\Orm;
use Core\ORM\Model;
use Core\Routing\Objects\File;
use DateTimeImmutable;

class Stop extends Model
{
    public static string $table = 'stops';

    #[Orm] public string $gtfs_id;

    #[Orm] public string $name;

    #[Orm] public ?string $info;

    #[Orm] public ?string $url;

    #[Orm] public string $lat;

    #[Orm] public string $lon;

    #[Orm] public ?File $image = null;

    #[Orm] public DateTimeImmutable $created_at;

    /** @return Report[] */
    #[HasChildren(Report::class, 'stop_id')]
    public function reports(): array
    {
        return $this->getRelated('reports');
    }

    public function imageUrl(): string
    {
        return "/storage/images/stops/{$this->id}";
    }

    /**
     * Lines that stop here, the other direction of the same pivot.
     *
     * @return TransportRoute[]
     */
    public function routes(): array
    {
        $routeStops = RouteStop::select(
            where: 'stop_id = ?',
            orderBy: 'route_id',
            bindings: [$this->id],
            with: ['route'],
        );

        $routes = [];
        foreach($routeStops as $routeStop) {
            $routes[] = $routeStop->route();
        }

        return $routes;
    }
}
