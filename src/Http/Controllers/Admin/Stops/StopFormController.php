<?php

namespace App\Http\Controllers\Admin\Stops;

use App\Models\Stop;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/stops/create and GET /admin/stops/{stop}
 *
 * The same form for both, `stop` is null when creating.
 */
class StopFormController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        /** @var Stop|null $stop */
        $stop = $this->parameters['stop'] ?? null;

        return new TwigView('admin.stops.form', [
            'stop' => $stop,
            'reportCount' => $stop ? count($stop->reports()) : 0,
        ]);
    }
}
