<?php

namespace App\Http\Middleware;

use App\Objects\Auth;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Keeps logged-in users away from guest-only pages, such as login and register.
 */
class RedirectIfAuthenticated implements Middleware
{
    public const string HOME_URL = '/';

    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        return Auth::check() ? Response::redirect(self::HOME_URL) : null;
    }
}
