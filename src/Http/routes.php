<?php

use App\Enums\Role;
use App\Http\Controllers\Admin\CommentStoreController;
use App\Http\Controllers\Admin\ReportDeleteController;
use App\Http\Controllers\Admin\ReportDetailController;
use App\Http\Controllers\Admin\ReportIndexController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\AdminLogoutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\StopImageController;
use App\Http\Controllers\Issues\IssueCreateController;
use App\Http\Controllers\Issues\IssueStoreController;
use App\Http\Controllers\Issues\MapController;
use App\Http\Middleware\MustBeAuthenticated;
use App\Http\Middleware\MustHaveRole;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Objects\AdminRoute;
use Core\Facades\App;
use Core\Routing\Controllers\Debug\PrettyDebugController;
use Core\Routing\Controllers\NotFoundController;
use Core\Routing\Objects\Response;
use Core\Routing\Objects\Route;
use Core\Views\TwigView;

App::inProduction()
    ? Route::fallback(NotFoundController::class)
    : Route::fallback(PrettyDebugController::class);

// Logins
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

Route::get('/admin/login', fn() => new TwigView('admin.auth.login'))
    ->middleware(RedirectIfAuthenticated::to('/admin/reports'));

Route::post('/admin/login', AdminLoginController::class)
    ->middleware(RedirectIfAuthenticated::to('/admin/reports'));

Route::post('/admin/logout', AdminLogoutController::class)
    ->middleware(MustBeAuthenticated::class);


// Admin
AdminRoute::get('/', fn() => Response::redirect(AdminLoginController::HOME_URL));
AdminRoute::get('/reports', ReportIndexController::class);
AdminRoute::get('/details/{report%m}', ReportDetailController::class);
AdminRoute::post('/details/{report%m}/delete', ReportDeleteController::class)
    ->middleware(MustHaveRole::of(Role::Admin));
AdminRoute::post('/details/{report%m}/comments', CommentStoreController::class);

// App
Route::get('/storage/images/{image%m}', ImageController::class)
    ->middleware(MustBeAuthenticated::class);

Route::get('/storage/stops/{stop%m}', StopImageController::class)
    ->middleware(MustBeAuthenticated::class);
Route::get('/', MapController::class)
    ->middleware(MustBeAuthenticated::class);

Route::get('/issues/create', IssueCreateController::class)
    ->middleware(MustBeAuthenticated::class);

Route::post('/issues', IssueStoreController::class)
    ->middleware(MustBeAuthenticated::class);




