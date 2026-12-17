<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Models\Report;
use App\Models\User;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/details/{report}/assign
 */
class AssignTechnicianController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var Report $report */
        $report = $this->parameters['report'];
        $detailUrl = "/admin/details/{$report->id}";
        $technicianId = $this->request->form['assigned_to'] ?? '';

        if($report->status->isClosed()) {
            return Response::redirect($detailUrl)->flash('status', 'Uzavřené hlášení už nejde přidělit.');
        }

        if($technicianId === '') {
            $report->assigned_to = null;
            $report->save();

            return Response::redirect($detailUrl)->flash('status', 'Přidělení zrušeno.');
        }

        $technician = User::find((int)$technicianId);
        if(! $technician || ! $technician->is(Role::Technician)) {
            return Response::redirect($detailUrl)
                ->withErrors(['assigned_to' => 'Vyberte technika ze seznamu.']);
        }

        $report->assigned_to = $technician->id;
        $report->save();

        return Response::redirect($detailUrl)->flash('status', "Přiděleno: {$technician->name}.");
    }
}
