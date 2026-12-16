<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Comment;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;
use Core\Views\TwigView;

/**
 * GET /issues/{report}
 */
class IssueDetailController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView|Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];

        // only the user that created it, or the technician it's assigned to, can view it.
        if($report->user_id !== Auth::id() && $report->assigned_to !== Auth::id()) {
            return Response::forbidden();
        }

        // template calls report.comments so its eager-loaded.
        Comment::loadEagerly($report->comments(), relationships: ['user']);

        $filter = $this->request->params['filter'] ?? 'open';
        $isOwner = $report->user_id === Auth::id();

        return new TwigView('issues.detail', [
            'report' => $report,
            'isOwner' => $isOwner,
            'canStart' => $report->canBeMovedBy(Auth::user(), ReportStatus::IN_PROGRESS),
            'canResolve' => $report->canBeMovedBy(Auth::user(), ReportStatus::RESOLVED),
            'backUrl' => ($isOwner ? '/issues' : '/tasks') . '?filter=' . urlencode($filter),
        ]);
    }
}
