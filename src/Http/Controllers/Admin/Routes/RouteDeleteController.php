<?php

namespace App\Http\Controllers\Admin\Routes;

use App\Models\TransportRoute;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/routes/{transportRoute}/delete
 *
 * The database cascades it, its rows in route_stops go too. The stops themselves stay.
 */
class RouteDeleteController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var TransportRoute $line */
        $line = $this->parameters['transportRoute'];
        $line->delete();

        return Response::redirect('/admin/routes')->flash('status', "Linka {$line->short_name} je smazaná.");
    }
}
