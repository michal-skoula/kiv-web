<?php

namespace App\Http\Controllers\Admin\Routes;

use App\Enums\Vehicle;
use App\Models\TransportRoute;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/routes
 */
class RouteIndexController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        $filters = [
            'q' => trim($this->request->params['q'] ?? ''),
            'type' => $this->request->params['type'] ?? '',
        ];

        $where = [];
        $bindings = [];

        if($filters['q'] !== '') {
            $where[] = '(short_name LIKE ? OR long_name LIKE ?)';
            $bindings[] = '%' . $filters['q'] . '%';
            $bindings[] = '%' . $filters['q'] . '%';
        }

        if($filters['type'] !== '') {
            $where[] = 'type = ?';
            $bindings[] = (int)$filters['type'];
        }

        $routes = TransportRoute::select(
            where: implode(' AND ', $where),
            orderBy: 'type, length(short_name), short_name',
            bindings: $bindings,
            with: ['routeStops'],
        );

        return new TwigView('admin.routes.index', [
            'routes' => $routes,
            'total' => App::db()->query('select count(*) from routes')->fetchColumn(),
            'filters' => $filters,
            'vehicles' => Vehicle::cases(),
        ]);
    }
}
