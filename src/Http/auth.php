<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\AdminLogoutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Objects\Auth;
use App\Objects\AuthedRoute;
use Core\Facades\App;
use Core\Routing\Objects\Response;
use Core\Routing\Objects\Route;
use Core\Views\TwigView;

Route::get('/login', fn() => new TwigView('auth.login'))
    ->middleware(RedirectIfAuthenticated::class);

Route::post('/login', LoginController::class)
    ->middleware(RedirectIfAuthenticated::class);

Route::get('/register', fn() => new TwigView('auth.register'))
    ->middleware(RedirectIfAuthenticated::class);

Route::post('/register', RegisterController::class)
    ->middleware(RedirectIfAuthenticated::class);

AuthedRoute::post('/logout', LogoutController::class);

Route::get('/admin/login', fn() => new TwigView('admin.auth.login'))
    ->middleware(RedirectIfAuthenticated::class);

Route::post('/admin/login', AdminLoginController::class)
    ->middleware(RedirectIfAuthenticated::class);

AuthedRoute::post('/admin/logout', AdminLogoutController::class);

if(! App::inProduction())
{
    Route::get('/whoami', fn() => Response::ok(json_encode(Auth::user()?->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
        ->addHeader('Content-Type', 'application/json'));
}

