<?php

namespace App\Http\Controllers\Admin\Routes;

use App\Enums\Vehicle;
use App\Models\RouteStop;
use App\Models\TransportRoute;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/routes and POST /admin/routes/{transportRoute}
 *
 * Creates a line, or updates it when the route has one. Its stops are replaced as a whole, in the order the form sends them, empty slots skipped. The colour picker sends `#rrggbb`, it's stored as `RRGGBB` like in GTFS.
 */
class RouteSaveController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var TransportRoute|null $line */
        $line = $this->parameters['transportRoute'] ?? null;
        $form = $this->request->form;
        $formUrl = $line ? "/admin/routes/{$line->id}" : '/admin/routes/create';

        $shortName = trim($form['short_name'] ?? '');
        $longName = trim($form['long_name'] ?? '');
        $gtfsId = trim($form['gtfs_id'] ?? '');
        $typeValue = $form['type'] ?? '';
        // cast to null because (int)'' == 0, which is TRAM - we love php!!
        $type = $typeValue === '' ? null : Vehicle::tryFrom((int)$typeValue);
        $color = strtoupper(ltrim(trim($form['color'] ?? ''), '#'));

        $errors = [];
        if($shortName === '') $errors['short_name'] = 'Vyplňte označení linky.';

        if($gtfsId === '') {
            $errors['gtfs_id'] = 'Vyplňte GTFS id.';
        }
        elseif(TransportRoute::select(where: 'gtfs_id = ? AND id != ?', bindings: [$gtfsId, $line->id ?? 0])) {
            $errors['gtfs_id'] = 'Linka s tímto GTFS id už existuje.';
        }

        if(! $type) $errors['type'] = 'Vyberte druh dopravy.';
        if(strlen($color) !== 6 || ! ctype_xdigit($color)) $errors['color'] = 'Vyberte barvu.';

        if($errors) {
            return Response::redirect($formUrl)
                ->withErrors($errors)
                ->withOldInput($form);
        }

        if(! $line) {
            $line = new TransportRoute();
        }

        $line->short_name = $shortName;
        $line->long_name = $longName === '' ? null : $longName;
        $line->gtfs_id = $gtfsId;
        $line->type = $type;
        $line->color = $color;
        $line->save();

        foreach($line->routeStops() as $routeStop) {
            $routeStop->delete();
        }

        $position = 1;
        foreach($form['stops'] ?? [] as $stopId) {
            if($stopId === '') {
                continue;
            }

            RouteStop::new([
                'route_id' => $line->id,
                'stop_id' => (int)$stopId,
                'position' => $position,
            ])->save();
            $position++;
        }

        return Response::redirect('/admin/routes')->flash('status', "Linka {$line->short_name} je uložená.");
    }
}
