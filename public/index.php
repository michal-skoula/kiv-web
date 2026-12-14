<?php

namespace App;

require_once __DIR__ . '/../vendor/autoload.php';

use Core\App\Application;
use Core\App\DataStores\PathsManager;
use Core\Facades\App;

Application::bootstrap(
    paths: new PathsManager(__DIR__ . '/../')
        ->setRoutesPath('src/Http/routes.php')
        ->setTemplatesPath('src/Views')
        ->setUploadsPath('public/storage/uploads')
    ,
    customEnv: []
);

$app = App::instance();
$app->handleHttpRequest();