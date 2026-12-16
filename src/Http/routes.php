<?php

use App\Enums\Role;
use App\Http\Controllers\Admin\AssignTechnicianController;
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
use App\Http\Controllers\Issues\IssueCommentController;
use App\Http\Controllers\Issues\IssueCreateController;
use App\Http\Controllers\Issues\IssueDeleteController;
use App\Http\Controllers\Issues\IssueDetailController;
use App\Http\Controllers\Issues\IssueIndexController;
use App\Http\Controllers\Issues\IssueResolveController;
use App\Http\Controllers\Issues\IssueStoreController;
use App\Http\Controllers\Issues\MapController;
use App\Http\Controllers\StopImageController;
use App\Http\Controllers\Tasks\TaskIndexController;
use App\Http\Middleware\MustHaveRole;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\Admin\Users\UserDisableController;
use App\Http\Controllers\Admin\Users\UserEnableController;
use App\Http\Controllers\Admin\Users\UserIndexController;
use App\Http\Controllers\Admin\Users\UserUpdateController;
use App\Objects\AdministratorRoute;
use App\Objects\AuthedRoute;
use App\Objects\DispatcherRoute;
use App\Objects\ReporterRoute;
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

AuthedRoute::post('/logout', LogoutController::class);

Route::get('/admin/login', fn() => new TwigView('admin.auth.login'))
    ->middleware(RedirectIfAuthenticated::class);

Route::post('/admin/login', AdminLoginController::class)
    ->middleware(RedirectIfAuthenticated::class);

AuthedRoute::post('/admin/logout', AdminLogoutController::class);


// Admin
DispatcherRoute::get('/', fn() => Response::redirect(AdminLoginController::HOME_URL));
DispatcherRoute::get('/reports', ReportIndexController::class);
DispatcherRoute::get('/details/{report%m}', ReportDetailController::class);
DispatcherRoute::post('/details/{report%m}/delete', ReportDeleteController::class);
DispatcherRoute::post('/details/{report%m}/comments', CommentStoreController::class);
DispatcherRoute::post('/details/{report%m}/assign', AssignTechnicianController::class);

AdministratorRoute::get('/users', UserIndexController::class);
AdministratorRoute::post('/users/{user%m}', UserUpdateController::class);
AdministratorRoute::post('/users/{user%m}/disable', UserDisableController::class);
AdministratorRoute::post('/users/{user%m}/enable', UserEnableController::class);

// App
ReporterRoute::get('/', MapController::class);

AuthedRoute::get('/storage/images/{image%m}', ImageController::class);
AuthedRoute::get('/storage/images/stops/{stop%m}', StopImageController::class);

ReporterRoute::get('/issues/create', IssueCreateController::class);
ReporterRoute::post('/issues', IssueStoreController::class);
ReporterRoute::get('/issues', IssueIndexController::class);

AuthedRoute::get('/issues/{report%m}', IssueDetailController::class);
AuthedRoute::post('/issues/{report%m}/comments', IssueCommentController::class);
ReporterRoute::post('/issues/{report%m}/resolve', IssueResolveController::class);
ReporterRoute::post('/issues/{report%m}/delete', IssueDeleteController::class);

Route::get('/tasks', TaskIndexController::class)
    ->middleware(MustHaveRole::of(Role::Technician));
