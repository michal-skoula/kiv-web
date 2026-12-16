<?php

namespace App\Http\Controllers\Admin\Routes;

use App\Enums\Vehicle;
use App\Models\TransportRoute;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/routes/create and GET /admin/routes/{transportRoute}
 *
 * The same form for both, `line` is null when creating.
 */
class RouteFormController extends Controller
{
    public function handle(): TwigView
    {
        /** @var TransportRoute|null $line */
        $line = $this->parameters['transportRoute'] ?? null;

        return new TwigView('admin.routes.form', [
            'line' => $line,
            'vehicles' => Vehicle::cases(),
        ]);
    }
}
