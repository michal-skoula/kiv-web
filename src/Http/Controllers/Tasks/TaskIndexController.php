<?php

namespace App\Http\Controllers\Tasks;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /tasks
 */
class TaskIndexController extends Controller
{
    public const array FILTERS = [
        'open' => 'Nevyřešené',
        'all' => 'Všechny',
    ];

    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        $filter = $this->request->params['filter'] ?? 'open';
        if(! array_key_exists($filter, self::FILTERS)) {
            $filter = 'open';
        }

        $where = 'assigned_to = ?';
        $bindings = [Auth::id()];

        if($filter === 'open') {
            $where .= ' AND status in (?, ?)';
            $bindings[] = ReportStatus::NEW->value;
            $bindings[] = ReportStatus::IN_PROGRESS->value;
        }

        $reports = Report::select(
            where: $where,
            orderBy: 'created_at ASC',
            bindings: $bindings,
            with: ['stop', 'category', 'images', 'comments'],
        );

        return new TwigView('tasks.index', [
            'reports' => $reports,
            'filter' => $filter,
            'filters' => self::FILTERS,
        ]);
    }
}
