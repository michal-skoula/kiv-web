<?php

namespace App\Http\Controllers\Admin;

use App\Models\Report;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/details/{report}/delete
 *
 * Admins only, the route adds the stricter gate.
 */
class ReportDeleteController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report Bound from the `{report%m}` route segment. */
        $report = $this->parameters['report'];
        $report->delete();

        return Response::redirect('/admin/reports')
            ->flash('status', "Hlášení #{$report->id} bylo smazáno.");
    }
}
