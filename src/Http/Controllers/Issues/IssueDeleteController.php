<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /issues/{report}/delete
 */
class IssueDeleteController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];

        // only the user that created it can delete it.
        if($report->user_id !== Auth::id()) {
            return Response::forbidden();
        }

        if($report->status === ReportStatus::RESOLVED) {
            return Response::redirect("/issues/{$report->id}")->flash('status', 'Vyřešené hlášení už nejde smazat.');
        }

        $report->delete();

        return Response::redirect('/issues')->flash('status', 'Hlášení bylo smazáno.');
    }
}
