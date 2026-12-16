<?php

namespace App\Http\Controllers\Admin\Users;

use App\Enums\Role;
use App\Models\User;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\Routing\Controllers\Controller;
use Core\Views\TwigView;

/**
 * GET /admin/users
 *
 * Every account, searchable by name or e-mail and filterable by role and status. Active ones first.
 */
class UserIndexController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): TwigView
    {
        $filters = [
            'q' => trim($this->request->params['q'] ?? ''),
            'role' => $this->request->params['role'] ?? '',
            'status' => $this->request->params['status'] ?? '',
        ];

        $where = [];
        $bindings = [];

        if($filters['q'] !== '') {
            $where[] = '(name LIKE ? OR email LIKE ?)';
            $bindings[] = '%' . $filters['q'] . '%';
            $bindings[] = '%' . $filters['q'] . '%';
        }

        if($filters['role'] !== '') {
            $where[] = 'role = ?';
            $bindings[] = (int)$filters['role'];
        }

        if($filters['status'] === 'active') {
            $where[] = 'is_disabled = 0';
        }
        elseif($filters['status'] === 'disabled') {
            $where[] = 'is_disabled = 1';
        }

        $users = User::select(
            where: implode(' AND ', $where),
            orderBy: 'is_disabled, role DESC, id',
            bindings: $bindings,
        );

        return new TwigView('admin.users.index', [
            'users' => $users,
            'total' => App::db()->query('select count(*) from users')->fetchColumn(),
            'filters' => $filters,
            'roles' => Role::cases(),
        ]);
    }
}
