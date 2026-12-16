<?php

namespace App\Http\Controllers\Admin\Users;

use App\Models\User;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /admin/users/{user}/disable
 */
class UserDisableController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        /** @var User $user */
        $user = $this->parameters['user'];

        if($user->id === Auth::id()) {
            return Response::redirect('/admin/users')->flash('status', 'Vlastní účet deaktivovat nejde.');
        }

        $user->is_disabled = true;
        $user->save();

        return Response::redirect('/admin/users')->flash('status', "Účet {$user->name} je deaktivovaný.");
    }
}
