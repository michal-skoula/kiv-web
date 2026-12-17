<?php

use App\Enums\Role;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AssignTechnicianController;
use App\Http\Controllers\Admin\CommentStoreController;
use App\Http\Controllers\Admin\ReportDeleteController;
use App\Http\Controllers\Admin\ReportDetailController;
use App\Http\Controllers\Admin\ReportIndexController;
use App\Http\Controllers\Admin\ReportStatusController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\Issues\IssueCommentController;
use App\Http\Controllers\Issues\IssueCreateController;
use App\Http\Controllers\Issues\IssueDeleteController;
use App\Http\Controllers\Issues\IssueDetailController;
use App\Http\Controllers\Issues\IssueIndexController;
use App\Http\Controllers\Issues\IssueResolveController;
use App\Http\Controllers\Issues\IssueStartController;
use App\Http\Controllers\Issues\IssueStoreController;
use App\Http\Controllers\Issues\MapController;
use App\Http\Controllers\StopImageController;
use App\Http\Controllers\Tasks\TaskIndexController;
use App\Http\Middleware\MustHaveRole;
use App\Http\Controllers\Admin\Routes\RouteDeleteController;
use App\Http\Controllers\Admin\Routes\RouteFormController;
use App\Http\Controllers\Admin\Routes\RouteIndexController;
use App\Http\Controllers\Admin\Routes\RouteSaveController;
use App\Http\Controllers\Admin\Stops\StopDeleteController;
use App\Http\Controllers\Admin\Stops\StopFormController;
use App\Http\Controllers\Admin\Stops\StopIndexController;
use App\Http\Controllers\Admin\Stops\StopSaveController;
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
use Core\Routing\Objects\Route;
use Core\Views\TwigView;

App::inProduction()
    ? Route::fallback(NotFoundController::class)
    : Route::fallback(PrettyDebugController::class);

require_once 'auth.php';


// Admin
Route::get('/admin', AdminHomeController::class);
DispatcherRoute::get('/reports', ReportIndexController::class);
DispatcherRoute::get('/details/{report%m}', ReportDetailController::class);
DispatcherRoute::post('/details/{report%m}/delete', ReportDeleteController::class);
DispatcherRoute::post('/details/{report%m}/comments', CommentStoreController::class);
DispatcherRoute::post('/details/{report%m}/assign', AssignTechnicianController::class);
DispatcherRoute::post('/details/{report%m}/status', ReportStatusController::class);

AdministratorRoute::get('/users', UserIndexController::class);
AdministratorRoute::post('/users/{user%m}', UserUpdateController::class);
AdministratorRoute::post('/users/{user%m}/disable', UserDisableController::class);
AdministratorRoute::post('/users/{user%m}/enable', UserEnableController::class);

AdministratorRoute::get('/stops', StopIndexController::class);
AdministratorRoute::get('/stops/create', StopFormController::class);
AdministratorRoute::post('/stops', StopSaveController::class);
AdministratorRoute::get('/stops/{stop%m}', StopFormController::class);
AdministratorRoute::post('/stops/{stop%m}', StopSaveController::class);
AdministratorRoute::post('/stops/{stop%m}/delete', StopDeleteController::class);

AdministratorRoute::get('/routes', RouteIndexController::class);
AdministratorRoute::get('/routes/create', RouteFormController::class);
AdministratorRoute::post('/routes', RouteSaveController::class);
AdministratorRoute::get('/routes/{transportRoute%m}', RouteFormController::class);
AdministratorRoute::post('/routes/{transportRoute%m}', RouteSaveController::class);
AdministratorRoute::post('/routes/{transportRoute%m}/delete', RouteDeleteController::class);

// App
AuthedRoute::get('/', MapController::class);

AuthedRoute::get('/storage/images/{image%m}', ImageController::class);
AuthedRoute::get('/storage/images/stops/{stop%m}', StopImageController::class);

ReporterRoute::get('/issues/create', IssueCreateController::class);
ReporterRoute::post('/issues', IssueStoreController::class);
ReporterRoute::get('/issues', IssueIndexController::class);

AuthedRoute::get('/issues/{report%m}', IssueDetailController::class);
AuthedRoute::post('/issues/{report%m}/comments', IssueCommentController::class);
ReporterRoute::post('/issues/{report%m}/resolve', IssueResolveController::class);
AuthedRoute::post('/issues/{report%m}/start', IssueStartController::class);
ReporterRoute::post('/issues/{report%m}/delete', IssueDeleteController::class);

Route::get('/tasks', TaskIndexController::class)
    ->middleware(MustHaveRole::of(Role::Technician));
