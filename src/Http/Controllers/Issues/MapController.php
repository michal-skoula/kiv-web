<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Models\Report;
use App\Models\RouteStop;
use App\Models\Stop;
use App\Models\TransportRoute;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;
use Core\Views\TwigView;

/**
 * GET /
 */
class MapController extends Controller
{
    public const array MAP_PARAMS = ['lat', 'lon', 'z', 'q'];

    /**
     * Picks the map position and search (`lat`, `lon`, `z`, `q`) out of query or form params, skipping empty ones.
     * Other pages pass it along, so going back to the map lands on the same spot.
     *
     * @return array<string, string>
     */
    public static function mapState(array $input): array
    {
        $state = [];

        foreach(self::MAP_PARAMS as $key) {
            if(isset($input[$key]) && $input[$key] !== '') {
                $state[$key] = $input[$key];
            }
        }

        return $state;
    }

    /**
     * @throws ORMException
     */
    public function handle(): TwigView|Response
    {
        $user = Auth::user();
        if(! $user->is(Role::Reporter)) {
            return Response::redirect($user->role->homeUrl());
        }

        $openReports = Report::select(
            where: 'status in (?, ?)',
            orderBy: 'created_at DESC',
            bindings: [ReportStatus::NEW->value, ReportStatus::IN_PROGRESS->value],
            with: ['category'],
        );

        $reportsByStop = [];
        foreach($openReports as $report) {
            $reportsByStop[$report->stop_id][] = [
                'status' => $report->status->value,
                'statusLabel' => $report->status->label(),
                'category' => $report->category()->name,
                'date' => $report->created_at->format('j. n. Y'),
                'description' => $report->description,
            ];
        }

        $routeStops = RouteStop::select(orderBy: 'route_id, position', with: ['route']);

        $stopIdsByRoute = [];
        $routesByStop = [];
        foreach($routeStops as $routeStop) {
            $stopIdsByRoute[$routeStop->route_id][] = $routeStop->stop_id;
            $routesByStop[$routeStop->stop_id][] = [
                'short_name' => $routeStop->route()->short_name,
                'color' => $routeStop->route()->color,
            ];
        }

        $routes = [];
        foreach(TransportRoute::all() as $route) {
            if(! isset($stopIdsByRoute[$route->id])) {
                continue;
            }

            $routes[] = [
                'short_name' => $route->short_name,
                'color' => $route->color,
                'stops' => $stopIdsByRoute[$route->id],
            ];
        }

        $stops = [];
        foreach(Stop::all() as $stop) {
            $stops[] = [
                ...$stop->toArray(),
                'image' => $stop->image ? $stop->imageUrl() : null,
                'reports' => $reportsByStop[$stop->id] ?? [],
                'routes' => $routesByStop[$stop->id] ?? [],
            ];
        }

        return new TwigView('issues.map', [
            'stops' => $stops,
            'routes' => $routes,
            'map' => self::mapState($this->request->params),
        ]);
    }
}
