<?php

namespace App\Http\Controllers\Admin\Users;

use App\Models\User;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/users/{user}/enable
 */
class UserEnableController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var User $user */
        $user = $this->parameters['user'];

        $user->is_disabled = false;
        $user->save();

        return Response::redirect('/admin/users')->flash('status', "Účet {$user->name} je znovu aktivní.");
    }
}
