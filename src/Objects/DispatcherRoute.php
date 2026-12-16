<?php

namespace App\Objects;

use App\Enums\Role;
use App\Http\Middleware\MustHaveRole;
use Closure;
use Core\Exceptions\RoutingException;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Route;

/**
 * A route for the dispatcher part under /admin: its path gets the `/admin` prefix and only dispatchers get through.
 *
 * Example: `DispatcherRoute::get('/reports', ...)` is `/admin/reports`.
 */
final class DispatcherRoute extends Route
{
    public const string PREFIX = '/admin';

    /**
     * @throws RoutingException
     *
     * @internal Use the named constructors, ex. `DispatcherRoute::get()`.
     */
    public function __construct(string $route, Method $method, string|Closure $controller)
    {
        parent::__construct(self::PREFIX . '/' . trim($route, '/'), $method, $controller);

        $this->middleware(MustHaveRole::of(Role::Dispatcher));
    }
}
