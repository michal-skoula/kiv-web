<?php

namespace App\Http\Controllers\Issues;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /issues
 */
class IssueIndexController extends Controller
{
    public const array FILTERS = [
        'open' => 'Nevyřešená',
        'commented' => 'S komentáři',
        'all' => 'Všechna',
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

        $where = 'user_id = ?';
        $bindings = [Auth::id()];

        if($filter === 'open') {
            $where .= ' AND status in (?, ?)';
            $bindings[] = ReportStatus::NEW->value;
            $bindings[] = ReportStatus::IN_PROGRESS->value;
        }
        elseif($filter === 'commented') {
            $where .= ' AND id in (select report_id from comments)';
        }

        $reports = Report::select(
            where: $where,
            orderBy: 'created_at DESC',
            bindings: $bindings,
            with: ['stop', 'category', 'images', 'comments'],
        );

        return new TwigView('issues.index', [
            'reports' => $reports,
            'filter' => $filter,
            'filters' => self::FILTERS,
        ]);
    }
}
