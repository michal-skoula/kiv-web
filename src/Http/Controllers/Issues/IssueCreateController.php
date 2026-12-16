<?php

namespace App\Http\Controllers\Issues;

use App\Models\Category;
use App\Models\Stop;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;
use Core\Views\TwigView;

/**
 * GET /issues/create
 */
class IssueCreateController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView|Response
    {
        // Map is passed so that the create page can restore the map's state.
        $map = MapController::mapState($this->request->params);
        $stop = Stop::find((int)($this->request->params['stop'] ?? 0));

        if(! $stop) {
            return Response::redirect('/?' . http_build_query($map))
                ->flash('status', 'Nejdřív vyberte zastávku na mapě.');
        }

        return new TwigView('issues.create', [
            'stop' => $stop,
            'categories' => Category::all(),
            'map' => $map,
        ]);
    }
}
