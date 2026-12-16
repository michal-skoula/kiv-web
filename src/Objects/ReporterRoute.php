<?php

namespace App\Objects;

use App\Enums\Role;
use App\Http\Middleware\MustHaveRole;
use Closure;
use Core\Exceptions\RoutingException;
use Core\Routing\Enums\Method;
use Core\Routing\Objects\Route;

/**
 * A route for the reporter part (map, reporting, my issues), only reporters get through.
 *
 * Example: `ReporterRoute::get('/issues', ...)`
 */
final class ReporterRoute extends Route
{
    /**
     * @throws RoutingException
     *
     * @internal Use the named constructors, ex. `ReporterRoute::get()`.
     */
    public function __construct(string $route, Method $method, string|Closure $controller)
    {
        parent::__construct($route, $method, $controller);

        $this->middleware(MustHaveRole::of(Role::Reporter));
    }
}
