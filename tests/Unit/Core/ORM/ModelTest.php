<?php

namespace Tests\Unit\Core\ORM;

use Core\App\Application;
use Core\App\DataStores\PathsManager;
use Core\Facades\App;

beforeAll(function () {
    Application::bootstrap(new PathsManager(__DIR__ . '/../../../../'));

    App::db()->prepare(<<<SQL
    DROP TABLE IF EXISTS test_posts_table;
    CREATE TABLE test_posts_table (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        body TEXT,
        status TEXT NOT NULL,
        is_pinned INTEGER NOT NULL DEFAULT 0,
        view_count INTEGER NOT NULL DEFAULT 0,
        tags TEXT NOT NULL DEFAULT '[]',
        created_at TEXT NOT NULL,
        published_at TEXT
    );
    SQL)->execute();
});

afterAll(function () {
    App::db()->prepare('DROP TABLE IF EXISTS test_posts_table')->execute();
});

//

