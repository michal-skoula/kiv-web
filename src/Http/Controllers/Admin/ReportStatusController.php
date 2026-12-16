<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/details/{report}/status
 *
 * The dispatcher moves a report to another status. Resolving or rejecting it needs a message.
 */
class ReportStatusController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];
        $user = Auth::user();
        $detailUrl = "/admin/details/{$report->id}";

        $status = ReportStatus::tryFrom($this->request->form['status'] ?? '');
        $resolution = trim($this->request->form['resolution'] ?? '');

        if(! $status || ! $report->canBeMovedBy($user, $status)) {
            return Response::redirect($detailUrl)->flash('status', 'Do tohoto stavu hlášení přesunout nejde.');
        }

        if($status->isClosed() && $resolution === '') {
            return Response::redirect($detailUrl)
                ->withErrors(['resolution' => 'Napište, jak se to vyřešilo, nebo proč je zamítnuté.'])
                ->withOldInput($this->request->form);
        }

        $report->moveTo($status, $user, $resolution);

        return Response::redirect($detailUrl)->flash('status', "Stav změněn: {$status->label()}.");
    }
}
