<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;

/**
 * POST /admin/login
 *
 * The same login as {@see LoginController}, but only for dispatchers and admins, and it lands in the admin part.
 */
class AdminLoginController extends LoginController
{
    public const string HOME_URL = '/admin/reports';
    public const string LOGIN_URL = '/admin/login';
    public const array ROLES = [Role::Dispatcher, Role::Admin];
}
