<?php

use Core\Facades\App;
use Core\Routing\Controllers\Debug\PrettyDebugController;
use Core\Routing\Controllers\NotFoundController;
use Core\Routing\Objects\Response;
use Core\Routing\Objects\Route;
use Core\Routing\Objects\Request;

if(! App::inProduction()) {
    Route::fallback(PrettyDebugController::class);
}

Route::get('/middleware/fail', fn(Request $request) => Response::ok());

Route::get('/users/{id%i}', PrettyDebugController::class)
    ->name('users.show.id');

Route::get('/users/{slug%s}', PrettyDebugController::class)
    ->name('users.show.slug');

Route::get('/users/{id%i}/{performances%i[]}/{?name}', PrettyDebugController::class)
    ->name('users.show.performance');

Route::get('/posts/{post%m[]}', PrettyDebugController::class);

Route::fallback(NotFoundController::class);


