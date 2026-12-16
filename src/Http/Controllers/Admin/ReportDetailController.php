<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Models\Comment;
use App\Models\Report;
use App\Models\User;
use App\Objects\Auth;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/details/{report}
 *
 * One report with everything a dispatcher needs to handle it.
 */
class ReportDetailController extends Controller
{
    public function handle(): TwigView
    {
        /** @var Report $report Bound from the `{report%m}` route segment. */
        $report = $this->parameters['report'];
        Comment::loadEagerly($report->comments(), ['user']);

        $nextStatuses = [];
        foreach(ReportStatus::cases() as $status) {
            if($report->canBeMovedBy(Auth::user(), $status)) {
                $nextStatuses[] = $status;
            }
        }

        return new TwigView('admin.reports.detail', [
            'report' => $report,
            'nextStatuses' => $nextStatuses,
            'technicians' => User::select(where: 'role = ?', orderBy: 'name', bindings: [Role::Technician->value]),
        ]);
    }
}
