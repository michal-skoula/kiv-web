<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /issues/{report}/resolve
 *
 * The author marks their own report as resolved, with a short note on how.
 */
class IssueResolveController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];
        $user = Auth::user();
        $detailUrl = "/issues/{$report->id}";

        if(! $report->canBeMovedBy($user, ReportStatus::RESOLVED)) {
            return Response::redirect($detailUrl)->flash('status', 'Tohle hlášení teď nejde označit jako vyřešené.');
        }

        $resolution = trim($this->request->form['resolution'] ?? '');
        if($resolution === '') {
            return Response::redirect($detailUrl)->withErrors(['resolution' => 'Napište, jak se to vyřešilo.']);
        }

        $report->moveTo(ReportStatus::RESOLVED, $user, $resolution);

        return Response::redirect($detailUrl)->flash('status', 'Hlášení je označené jako vyřešené.');
    }
}
