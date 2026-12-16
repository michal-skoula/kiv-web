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
        private ?string $redirectUrl = null
    ) {}

    /**
     * @param string|null $url Where to send logged-in users, or null for their role's home page.
     */
    public static function to(?string $url = null): self
    {
        return new self($url);
    }
    /**
     * @inheritDoc
     */
    public function handle(Request $request): Response|null
    {
        if(! Auth::check()) {
            return null;
        }

        return Response::redirect($this->redirectUrl ?? Auth::user()->role->homeUrl());
    }
}
