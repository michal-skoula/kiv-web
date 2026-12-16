<?php

/**
 * Report categories, ids 1 to 9 in this order. 03_reports_seeder.php points at these ids.
 *
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Models\Category;

// Keys are column names and values are in database format, the same as a row coming out of SELECT.
$categories = [
    [
        'name' => 'Rozbité sklo přístřešku',
        'created_at' => '2026-12-15T09:00:00+01:00',
    ],
    [
        'name' => 'Nefunkční odjezdová tabule',
        'created_at' => '2026-12-15T09:01:00+01:00',
    ],
    [
        'name' => 'Nefunkční jízdenkový automat',
        'created_at' => '2026-12-15T09:02:00+01:00',
    ],
    [
        'name' => 'Graffiti nebo poškození',
        'created_at' => '2026-12-15T09:03:00+01:00',
    ],
    [
        'name' => 'Chybějící nebo chybný jízdní řád',
        'created_at' => '2026-12-15T09:04:00+01:00',
    ],
    [
        'name' => 'Nefunkční výtah nebo rampa',
        'created_at' => '2026-12-15T09:05:00+01:00',
    ],
    [
        'name' => 'Rozbitá lavička nebo koš',
        'created_at' => '2026-12-15T09:06:00+01:00',
    ],
    [
        'name' => 'Nefunkční osvětlení',
        'created_at' => '2026-12-15T09:07:00+01:00',
    ],
    [
        'name' => 'Jiné',
        'created_at' => '2026-12-15T09:08:00+01:00',
    ],
];

foreach($categories as $category) {
    Category::new($category)->save();
}
