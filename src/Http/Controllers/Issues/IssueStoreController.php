<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Image;
use App\Models\Report;
use App\Models\Stop;
use App\Objects\Auth;
use Core\Exceptions\ApplicationException;
use Core\Exceptions\FileException;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Enums\FileExtension;
use Core\Routing\Enums\UploadStatusCode;
use Core\Routing\Objects\FileUpload;
use Core\Routing\Objects\Response;

/**
 * POST /issues
 */
class IssueStoreController extends Controller
{
    /**
     * @throws ORMException
     * @throws FileException
     * @throws ApplicationException
     */
    public function handle(): Response
    {
        $form = $this->request->form;
        // Map is looked up to restore state after redirect to map
        $map = MapController::mapState($form);

        $stopId = (int)($form['stop_id'] ?? 0);
        $categoryId = (int)($form['category_id'] ?? 0);
        $description = trim($form['description'] ?? '');

        /** @var FileUpload[] $uploads */
        $uploads = [];
        foreach($this->request->files['images'] ?? [] as $upload) {
            if($upload->status !== UploadStatusCode::NoFileUploaded) {
                $uploads[] = $upload;
            }
        }

        $errors = [];
        if(! Stop::find($stopId)) $errors['stop_id'] = 'Vyberte zastávku.';
        if(! Category::find($categoryId)) $errors['category_id'] = 'Vyberte kategorii.';
        if($description === '') $errors['description'] = 'Popište, co je špatně.';

        foreach($uploads as $upload) {
            if($upload->status === UploadStatusCode::TooLarge) {
                $errors['images'] = 'Fotka může mít nejvýš 10 MB.';
            }
            elseif($upload->status !== UploadStatusCode::Ok) {
                $errors['images'] = 'Fotku se nepodařilo nahrát, zkuste to znovu.';
            }
            elseif($upload->extension === FileExtension::NoExtension) {
                $errors['images'] = 'Fotky musí být JPEG, PNG nebo GIF.';
            }
        }

        if($errors) {
            // back to the same stop's form with the map state kept, errors and input
            // survive one request in the session. photos can't be refilled.
            return Response::redirect('/issues/create?' . http_build_query(['stop' => $stopId] + $map))
                ->withErrors($errors)
                ->withOldInput($form);
        }

        $report = Report::new([
            'user_id' => Auth::id(),
            'category_id' => $categoryId,
            'stop_id' => $stopId,
            'status' => ReportStatus::NEW,
            'description' => $description,
        ]);
        $report->save();

        foreach($uploads as $upload) {
            Image::new([
                'report_id' => $report->id,
                'file' => $upload->save(),
            ])->save();
        }

        return Response::redirect('/?' . http_build_query($map))
            ->flash('status', 'Hlášení bylo odesláno.');
    }
}
