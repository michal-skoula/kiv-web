<?php

namespace App\Http\Controllers\Admin\Stops;

use App\Models\Stop;
use Core\Exceptions\ApplicationException;
use Core\Exceptions\FileException;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Enums\FileExtension;
use Core\Routing\Enums\UploadStatusCode;
use Core\Routing\Objects\FileUpload;
use Core\Routing\Objects\Response;

/**
 * POST /admin/stops and POST /admin/stops/{stop}
 *
 * Creates a stop, or updates it when the route has one. A new photo replaces the old one, an empty file input keeps it.
 */
class StopSaveController extends Controller
{
    /**
     * @throws ORMException
     * @throws FileException
     * @throws ApplicationException
     */
    public function handle(): Response
    {
        /** @var Stop|null $stop */
        $stop = $this->parameters['stop'] ?? null;
        $form = $this->request->form;
        $formUrl = $stop ? "/admin/stops/{$stop->id}" : '/admin/stops/create';

        $name = trim($form['name'] ?? '');
        $gtfsId = trim($form['gtfs_id'] ?? '');
        $info = trim($form['info'] ?? '');
        $url = trim($form['url'] ?? '');
        $lat = trim($form['lat'] ?? '');
        $lon = trim($form['lon'] ?? '');

        /** @var FileUpload|null $upload */
        $upload = $this->request->files['image'] ?? null;
        if($upload && $upload->status === UploadStatusCode::NoFileUploaded) {
            $upload = null;
        }

        $errors = [];
        if($name === '') $errors['name'] = 'Vyplňte název.';

        if($gtfsId === '') {
            $errors['gtfs_id'] = 'Vyplňte GTFS id.';
        }
        elseif(Stop::select(where: 'gtfs_id = ? AND id != ?', bindings: [$gtfsId, $stop->id ?? 0])) {
            $errors['gtfs_id'] = 'Zastávka s tímto GTFS id už existuje.';
        }

        if(! is_numeric($lat) || $lat < -90 || $lat > 90) $errors['lat'] = 'Zadejte zeměpisnou šířku, nebo klikněte do mapy.';
        if(! is_numeric($lon) || $lon < -180 || $lon > 180) $errors['lon'] = 'Zadejte zeměpisnou délku, nebo klikněte do mapy.';
        if($url !== '' && ! filter_var($url, FILTER_VALIDATE_URL)) $errors['url'] = 'Zadejte celou adresu, ex. https://pid.cz/…';

        if($upload && $upload->status === UploadStatusCode::TooLarge) {
            $errors['image'] = 'Fotka může mít nejvýš 10 MB.';
        }
        elseif($upload && $upload->status !== UploadStatusCode::Ok) {
            $errors['image'] = 'Fotku se nepodařilo nahrát, zkuste to znovu.';
        }
        elseif($upload && $upload->extension === FileExtension::NoExtension) {
            $errors['image'] = 'Fotka musí být JPEG, PNG nebo GIF.';
        }

        if($errors) {
            return Response::redirect($formUrl)
                ->withErrors($errors)
                ->withOldInput($form);
        }

        if(! $stop) {
            $stop = new Stop();
        }

        $stop->name = $name;
        $stop->gtfs_id = $gtfsId;
        $stop->info = $info === '' ? null : $info;
        $stop->url = $url === '' ? null : $url;
        $stop->lat = $lat;
        $stop->lon = $lon;

        if($upload) {
            $stop->image = $upload->save();
        }

        $stop->save();

        return Response::redirect('/admin/stops')->flash('status', "Zastávka {$stop->name} je uložená.");
    }
}
