<?php

namespace App\Http\Controllers\Admin\Stops;

use App\Models\Stop;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/stops
 */
class StopIndexController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        $q = trim($this->request->params['q'] ?? '');

        if($q === '') {
            $stops = Stop::select(orderBy: 'name, id');
        }
        else {
            $stops = Stop::select(
                where: 'name LIKE ? OR gtfs_id LIKE ?',
                orderBy: 'name, id',
                bindings: ['%' . $q . '%', '%' . $q . '%'],
            );
        }

        return new TwigView('admin.stops.index', [
            'stops' => $stops,
            'total' => App::db()->query('select count(*) from stops')->fetchColumn(),
            'q' => $q,
        ]);
    }
}
