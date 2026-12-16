<?php

namespace App\Http\Controllers;

use App\Models\Stop;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * GET /storage/images/stops/{stop}
 */
class StopImageController extends Controller
{
    public function handle(): Response
    {
        /** @var Stop $stop */
        $stop = $this->parameters['stop'];

        if(! $stop->image) {
            return Response::notFound();
        }

        return Response::file($stop->image);
    }
}
