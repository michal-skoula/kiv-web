<?php

namespace App\Models;

use Core\ORM\Attributes\HasChildren;
use Core\ORM\Attributes\ORM;
use Core\ORM\Model;
use Core\Routing\Objects\File;
use DateTimeImmutable;

class Stop extends Model
{
    public static string $table = 'stops';

    #[ORM] public string $gtfs_id;

    #[ORM] public string $name;

    #[ORM] public ?string $info;

    #[ORM] public ?string $url;

    #[ORM] public string $lat;

    #[ORM] public string $lon;

    #[ORM] public ?File $image = null;

    #[ORM] public DateTimeImmutable $created_at;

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
