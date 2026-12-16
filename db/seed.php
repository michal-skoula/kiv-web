<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Core\App\Application;
use Core\App\DataStores\PathsManager;
use Core\Logging\Logger;
use Core\Logging\LogLevel;

Application::bootstrap(
    paths: new PathsManager(__DIR__ . '/../')->setUploadsPath('storage/uploads')
);

const SEEDERS_PATH = __DIR__ . '/Seeders/';

$logger = new Logger(minLogLevel: LogLevel::DEBUG);
$seeders = scandir(SEEDERS_PATH);
$seeders = array_filter($seeders, fn($file) =>
    is_file(SEEDERS_PATH . $file) &&
    str_contains(haystack: $file, needle: '_seeder.php'));

if(empty($seeders)) {
    $logger->error('No seeders found.');
    exit(1);
}

$logger->info('Found ' . count($seeders) . ' seeders');

foreach ($seeders as $seeder) {
    $logger->info('Running: ' . $seeder);
    require_once SEEDERS_PATH . $seeder;
}

$logger->info('Seeded successfully.');