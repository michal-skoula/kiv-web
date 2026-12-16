<?php

namespace App\Http\Controllers\Auth;

/**
 * POST /admin/logout
 *
 * The same logout as {@see LogoutController}, but it goes back to the admin login.
 */
class AdminLogoutController extends LogoutController
{
    public const string REDIRECT_URL = AdminLoginController::LOGIN_URL;
}
