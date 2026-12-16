<?php

namespace Core\Routing\Objects;

use Closure;
use Core\Exceptions\RoutingException;
use Core\Facades\App;
use Core\Routing\Contracts\Middleware;
use Core\Routing\Controllers\Controller;
use Core\Routing\Controllers\NotFoundController;
use Core\Routing\Enums\Method;
use Core\Routing\Services\RouteObjectBindingService;
use Core\Routing\Services\RouteParameterService;
use Core\Routing\Services\RouteResolverService;
use Core\Views\View;
use Throwable;

final class Router
{
    /**
     * Registered routes via `registerRoute`, keyed by route type.
     *
     * @var array{string, array<Route>}
     */
    public array $routes = [];

    /**
     * The Request object.
     *
     * @var Request
     */
    public readonly Request $request;

    /**
     * Controller responsible for all requests which don't resolve to a defined Route.
     *
     * @var class-string<Controller>|Closure
     */
    private string|Closure $fallbackController;

    /**
     * @param ?Request $request
     * @param class-string<Controller> $fallbackController
     */
    public function __construct(?Request $request = null, string $fallbackController = NotFoundController::class)
    {
        $this->request = $request ?? Request::current();
        $this->fallbackController = $fallbackController;
    }

    /**
     * Registers a Route in the router.
     *
     * @param Route $route
     * @return void
     */
    public function registerRoute(Route $route): void
    {
        $type = $route->method->value;
        $this->routes[$type][] = $route;
    }

    /**
     * Sets the controller responsible for handling all fall-through traffic.
     *
     * @param class-string<Controller>|Closure $controller
     * @return void
     */
    public function setFallbackController(string|Closure $controller): void
    {
        $this->fallbackController = $controller;
    }

    /**
     * @throws RoutingException
     */
    public function handleRequest(): Response
    {
        if($this->request->method === Method::UNSUPPORTED) {
            return new Response(405, "Method Not Allowed");
        }

        $route = $this->resolveRoute();
        if(! $route) {
            $result = $this->executeController($this->fallbackController, $route);
            return $this->executeResult($result);
        }

        /** @var array<class-string<Middleware>|Middleware> $middleware */
        $middleware = array_merge(App::instance()->defaultMiddleware, $route->middleware ?? []);
        foreach($middleware as $mw) {
            // Class names are only built here, so routes that never match never construct their middleware.
            $instance = $mw instanceof Middleware ? $mw : new $mw();
            $response = $instance->handle($this->request);
            $response?->send();
        }

        // Maps the type enum to the value for binding
        $paramsWithoutBindings = new RouteParameterService($route, $this->request->uri)
            ->resolveParameters();

        // Runs the Binding Resolver as defined on the DataType enum
        try {
            $params = RouteObjectBindingService::bind($paramsWithoutBindings);
        } catch (RoutingException $e) {
            return new $this->fallbackController($this->request, parameters: ['Error' => $e->getMessage()])->handle();
        } catch (Throwable $e) {
            return Response::serverError($e->getMessage());
        }

        // Handling (Controller)
        /** @var class-string<Controller>|Closure $handler */
        $result = $this->executeController($route->controller, $route, $params);
        return $this->executeResult($result);

    }

    private function resolveRoute(): Route|null
    {
        $method = $this->request->method->value;
        $routes = $this->routes[$method] ?? [];

        if(! $routes) {
            return null;
        }

        return new RouteResolverService($routes, $this->request->uri)
            ->findRouteOrNull();
    }

    /**
     * @param class-string<Controller>|Closure $controller
     */
    private function executeController(Closure|string $controller, ?Route $route, array $params = []): View|Response
    {
        return $controller instanceof Closure
            ? $controller($this->request, $route, $params)
            : new $controller($this->request, $route, $params)->handle();
    }

    private function executeResult(Response|View $result): Response
    {
        if($result instanceof Response) {
            return $result;
        }
        else {
            try {
                return $result->render();
            } catch (Throwable $e) {
                return Response::serverError($e->getMessage());
            }
        }
    }
}