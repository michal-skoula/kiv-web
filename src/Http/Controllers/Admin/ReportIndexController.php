<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Report;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Session;
use Core\Views\TwigView;

/**
 * GET /admin/reports
 *
 * The dispatcher's queue of reports, with search, filters and sorting from the query string.
 */
class ReportIndexController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        $filters = [
            'q' => trim($this->request->params['q'] ?? ''),
            'sort' => $this->request->params['sort'] ?? 'newest',
            'category' => $this->request->params['category'] ?? '',
            'status' => $this->request->params['status'] ?? '',
        ];

        $whereQ = [];
        $bindings = [];
        if(! empty($filters['q'])) {
            $whereQ[] = '(description LIKE ? OR stop_id in (select id from stops where name LIKE ?))';
            $bindings[] = '%' . $filters['q'] . '%';
            $bindings[] = '%' . $filters['q'] . '%';
        }

        if(! empty($filters['category'])) {
            $whereQ[] = "category_id in (select id from categories where id = ?)";
            $bindings[] = $filters['category'];
        }

        if(! empty($filters['status'])) {
            $whereQ[] = "status = ?";
            $bindings[] = $filters['status'];
        }

        $sort = match($filters['sort']) {
            'oldest' => 'created_at ASC',
            'photos' => '(select count(*) from images where images.report_id = reports.id) DESC, created_at DESC',
            'comments' => '(select count(*) from comments where comments.report_id = reports.id) DESC, created_at DESC',
            default => 'created_at DESC',
        };

        $reports = Report::select(
            where: implode(' AND ', $whereQ),
            orderBy: $sort,
            bindings: $bindings,
            with: ['stop', 'category', 'images', 'comments']
        );

        $total = App::db()->query('select count(*) from reports')->fetchColumn();

        return new TwigView('admin.reports.index', [
            'reports' => $reports,
            'total' => $total,
            'filters' => $filters,
            'categories' => Category::all(),
            'statuses' => ReportStatus::cases(),
        ]);
    }
}
