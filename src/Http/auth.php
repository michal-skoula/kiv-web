<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\MustBeAuthenticated;
use App\Http\Middleware\RedirectIfAuthenticated;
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

Route::post('/logout', LogoutController::class)
    ->middleware(MustBeAuthenticated::class);