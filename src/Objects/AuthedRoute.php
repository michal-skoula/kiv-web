<?php

namespace App\Objects;

use App\Http\Middleware\MustBeAuthenticated;
use Closure;
use Core\Exceptions\RoutingException;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Route;

/**
 * A route only logged-in users can open, guests are sent to log in.
 *
 * Example: `AuthRoute::get('/issues', ...)`
 */
final class AuthedRoute extends Route
{
    /**
     * @throws RoutingException
     *
     * @internal Use the named constructors, ex. `AuthRoute::get()`.
     */
    public function __construct(string $route, Method $method, string|Closure $controller)
    {
        parent::__construct($route, $method, $controller);

        $this->middleware(MustBeAuthenticated::class);
    }
}
