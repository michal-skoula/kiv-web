<?php

namespace App\Http\Controllers\Admin\Stops;

use App\Models\Stop;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/stops/{stop}/delete
 *
 * The database cascades it: its reports go too (and with them their images and comments), and it drops off every line.
 */
class StopDeleteController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Stop $stop */
        $stop = $this->parameters['stop'];
        $stop->delete();

        return Response::redirect('/admin/stops')->flash('status', "Zastávka {$stop->name} je smazaná.");
    }
}
