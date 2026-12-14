<?php

namespace App;

require_once __DIR__ . '/../vendor/autoload.php';

use App\Objects\Auth;
use Core\App\Application;
use Core\App\DataStores\PathsManager;
use Core\Facades\App;
use Core\Routing\Middleware\PostMaxSizeFix;
use Core\Routing\Objects\Response;
use Throwable;
use Twig\TwigFunction;

try {
    Application::bootstrap(
        paths: new PathsManager(__DIR__ . '/../')
            ->setRoutesPath('src/Http/routes.php')
            ->setTemplatesPath('src/Views')
            ->setUploadsPath('storage/uploads')
        ,
        customEnv: [],
        defaultMiddleware: [
            PostMaxSizeFix::class,
        ]
    );

    // Registered here rather than in core, because Auth belongs to the app.
    App::twig()->addFunction(new TwigFunction('auth_user', fn() => Auth::user()));

    $app = App::instance();
    $app->handleHttpRequest();
}
catch (Throwable $e) {
    if(App::inProduction()) {
        return Response::serverError("Something went wrong. Please try again later.");
    }

    // Re-throw in development so the error isn't swallowed.
    throw $e;
}
