<?php

namespace App\Http\Controllers\Admin\Users;

use App\Enums\Role;
use App\Models\User;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/users/{user}
 */
class UserUpdateController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var User $user */
        $user = $this->parameters['user'];

        if($user->id === Auth::id()) {
            return Response::redirect('/admin/users')->flash('status', 'Vlastní účet tady upravit nejde.');
        }

        $role = Role::tryFrom((int)($this->request->form['role'] ?? 0));
        if(! $role) {
            return Response::redirect('/admin/users')->flash('status', 'Neznámá role.');
        }

        $user->role = $role;
        $user->save();

        return Response::redirect('/admin/users')->flash('status', "Uloženo: {$user->name}.");
    }
}
