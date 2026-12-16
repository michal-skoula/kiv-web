<?php

namespace App\Http\Controllers\Admin\Routes;

use App\Enums\Vehicle;
use App\Models\Stop;
use App\Models\TransportRoute;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/routes/create and GET /admin/routes/{transportRoute}
 *
 * The same form for both, `line` is null when creating.
 */
class RouteFormController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        /** @var TransportRoute|null $line */
        $line = $this->parameters['transportRoute'] ?? null;

        $lineStopIds = [];
        if($line) {
            foreach($line->stops() as $stop) {
                $lineStopIds[] = $stop->id;
            }
        }

        return new TwigView('admin.routes.form', [
            'line' => $line,
            'vehicles' => Vehicle::cases(),
            'stops' => Stop::select(orderBy: 'name'),
            'lineStopIds' => $lineStopIds,
        ]);
    }
}
