<?php

namespace App\Objects;

use App\Enums\Role;
use App\Http\Middleware\MustHaveRole;
use Closure;
use Core\Exceptions\RoutingException;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Route;

/**
 * A route for the administrator part under /admin: its path gets the `/admin` prefix and only admins get through.
 *
 * Example: `AdministratorRoute::get('/users', ...)` is `/admin/users`.
 */
final class AdministratorRoute extends Route
{
    public const string PREFIX = '/admin';

    /**
     * @throws RoutingException
     *
     * @internal Use the named constructors, ex. `AdministratorRoute::get()`.
     */
    public function __construct(string $route, Method $method, string|Closure $controller)
    {
        parent::__construct(self::PREFIX . '/' . trim($route, '/'), $method, $controller);

        $this->middleware(MustHaveRole::of(Role::Admin));
    }
}
