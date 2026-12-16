<?php

namespace App\Http\Controllers\Admin\Stops;

use App\Models\Stop;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/stops/create and GET /admin/stops/{stop}
 *
 * The same form for both, `stop` is null when creating.
 */
class StopFormController extends Controller
{
    public function handle(): TwigView
    {
        /** @var Stop|null $stop */
        $stop = $this->parameters['stop'] ?? null;

        return new TwigView('admin.stops.form', [
            'stop' => $stop,
        ]);
    }
}
