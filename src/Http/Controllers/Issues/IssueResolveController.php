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

        if($report->user_id !== Auth::id()) {
            return Response::forbidden();
        }

        $report->status = ReportStatus::RESOLVED;
        $report->save();

        return Response::redirect("/issues/{$report->id}")->flash('status', 'Hlášení je označené jako vyřešené.');
    }
}
