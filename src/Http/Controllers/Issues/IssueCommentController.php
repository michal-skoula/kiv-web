<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Comment;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /issues/{report}/comments
 */
class IssueCommentController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];

        // only the user that created it, or the technician it's assigned to, can comment on it.
        if($report->user_id !== Auth::id() && $report->assigned_to !== Auth::id()) {
            return Response::forbidden();
        }

        $body = trim($this->request->form['body'] ?? '');
        $detailUrl = "/issues/{$report->id}";

        if($report->status === ReportStatus::RESOLVED) {
            return Response::redirect($detailUrl)->flash('status', 'K vyřešenému hlášení už nejde psát komentáře.');
        }

        if($body === '') {
            return Response::redirect($detailUrl)
                ->withErrors(['body' => 'Napište komentář.']);
        }

        Comment::new([
            'report_id' => $report->id,
            'user_id' => Auth::id(),
            'body' => $body,
        ])->save();

        return Response::redirect($detailUrl)->flash('status', 'Komentář přidán.');
    }
}
