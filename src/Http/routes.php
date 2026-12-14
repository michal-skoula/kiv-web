<?php

use Core\Facades\App;
use Core\Routing\Controllers\Debug\PrettyDebugController;
use Core\Routing\Controllers\NotFoundController;
use Core\Routing\Objects\Route;
use Core\Views\TwigView;

if(! App::inProduction()) {
    Route::fallback(PrettyDebugController::class);
}

require_once 'auth.php';

Route::get('/', fn() => new TwigView('home'));

Route::fallback(NotFoundController::class);


