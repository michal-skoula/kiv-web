<?php

namespace App\Objects;

use App\Enums\Role;
use App\Http\Middleware\MustHaveRole;
use Closure;
use Core\Exceptions\RoutingException;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Route;

/**
 * A route for /admin: its path gets the `/admin` prefix and only dispatchers and admins get through.
 *
 * Example: `AdminRoute::get('/reports', ...)` is `/admin/reports`.
 */
final class AdminRoute extends Route
{
    public const string PREFIX = '/admin';

    /**
     * @throws RoutingException
     *
     * @internal Use the named constructors, ex. `AdminRoute::get()`.
     */
    public function __construct(string $route, Method $method, string|Closure $controller)
    {
        parent::__construct(self::PREFIX . '/' . trim($route, '/'), $method, $controller);

        $this->middleware(MustHaveRole::of(Role::Dispatcher, Role::Admin));
    }
}
