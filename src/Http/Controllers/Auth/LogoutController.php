<?php

namespace App\Http\Controllers\Auth;

use App\Objects\Auth;
use Core\Routing\Controllers\Controller;
use Core\Routing\Objects\Response;

/**
 * POST /logout
 *
 * The admin part reuses this with a different constant, see {@see AdminLogoutController}.
 */
class LogoutController extends Controller
{
    /** Where to go after logging out. */
    public const string REDIRECT_URL = '/';

    public function handle(): Response
    {
        Auth::logout();

        return Response::redirect(static::REDIRECT_URL, permanent: true)
            ->flash('status', 'You are logged out.');
    }
}
