<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /issues/{report}/start
 *
 * The assigned technician starts the repair, the report moves from new to in progress.
 */
class IssueStartController extends Controller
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

        if(! $report->canBeMovedBy($user, ReportStatus::IN_PROGRESS)) {
            return Response::redirect($detailUrl)->flash('status', 'Tohle hlášení teď nejde začít opravovat.');
        }

        $report->moveTo(ReportStatus::IN_PROGRESS, $user);

        return Response::redirect($detailUrl)->flash('status', 'Oprava je zahájená.');
    }
}
