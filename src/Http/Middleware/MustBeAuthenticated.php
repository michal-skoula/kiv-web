<?php

namespace App\Http\Middleware;

use App\Objects\Auth;
use Core\Exceptions\ORMException;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Sends guests to the login page.
 *
 * Remembers the page they asked for, so the login controller can send them back to it.
 */
class MustBeAuthenticated implements Middleware
{
    public const string LOGIN_URL = '/login';

    /**
     * Session key holding the URL a guest tried to open before being sent to log in.
     */
    public const string INTENDED_URL_KEY = '_intended_url';

    /**
     * @param string $loginUrl Where guests are sent, ex. `/admin/login` for the admin part.
     */
    public function __construct(
        private string $loginUrl = self::LOGIN_URL,
    ) {}

    /**
     * @inheritDoc
     *
     * @throws ORMException
     */
    public function handle(Request $request): Response|null
    {
        if(Auth::check()) {
            return null;
        }

        // Only pages can be returned to. Sending someone back to a POST-only URL like /logout
        // would make the browser GET it after login, which hits a route that doesn't exist.
        if($request->method === Method::GET) {
            $request->session->put(self::INTENDED_URL_KEY, $request->uri);
        }

        return Response::redirect($this->loginUrl);
    }
}
