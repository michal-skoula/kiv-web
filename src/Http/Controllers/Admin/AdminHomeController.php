<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Auth\AdminLoginController;
use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * GET /admin
 *
 * Sends each role to its own home page, guests to the admin login.
 */
class AdminHomeController extends Controller
{
    /**
     * @throws ORMException
     */
    public function handle(): Response
    {
        if(! Auth::check()) {
            return Response::redirect(AdminLoginController::LOGIN_URL);
        }

        return Response::redirect(Auth::user()->role->homeUrl());
    }
}
