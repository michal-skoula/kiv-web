<?php

namespace App\Http\Middleware;

use App\Objects\Auth;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Objects\Request;
use Core\Routing\Objects\Response;

/**
 * Keeps logged-in users away from guest-only pages, such as login and register.
 */
final class RedirectIfAuthenticated implements Middleware
{
    public function __construct(
        private string $redirectUrl = '/'
    ) {}

    /**
     * @param string $url Where to redirect the user after auth succeeds.
     */
    public static function to(string $url = '/'): self
    {
        return new self($url);
    }
    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        return Auth::check() ? Response::redirect($this->redirectUrl) : null;
    }
}
