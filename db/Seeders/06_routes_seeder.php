<?php

/**
 * Real PID lines taken from the GTFS feed (routes.txt), a few of every vehicle type.
 *
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Enums\Vehicle;
use App\Models\TransportRoute;

$routes = [
    [
        'gtfs_id' => 'L991',
        'short_name' => 'A',
        'long_name' => 'Nemocnice Motol - Petřiny - Skalka - Depo Hostivař',
        'type' => Vehicle::METRO,
        'color' => '00A562',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L992',
        'short_name' => 'B',
        'long_name' => 'Zličín - Černý Most',
        'type' => Vehicle::METRO,
        'color' => 'F8B322',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L993',
        'short_name' => 'C',
        'long_name' => 'Letňany - Ládví - Háje',
        'type' => Vehicle::METRO,
        'color' => 'CF003D',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L2',
        'short_name' => '2',
        'long_name' => 'Sídliště Petřiny - Náměstí Bratří Synků',
        'type' => Vehicle::TRAM,
        'color' => '7A0603',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L9',
        'short_name' => '9',
        'long_name' => 'Sídliště Řepy - Spojovací',
        'type' => Vehicle::TRAM,
        'color' => '7A0603',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L17',
        'short_name' => '17',
        'long_name' => 'Vozovna Kobylisy - Březiněveská - Sídliště Modřany - Libuš',
        'type' => Vehicle::TRAM,
        'color' => '7A0603',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L22',
        'short_name' => '22',
        'long_name' => 'Bílá Hora - Vypich - Zahradní Město - Nádraží Hostivař',
        'type' => Vehicle::TRAM,
        'color' => '7A0603',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L91',
        'short_name' => '91',
        'long_name' => 'Divoká Šárka - Staré Strašnice',
        'type' => Vehicle::TRAM,
        'color' => '7A0603',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L52',
        'short_name' => '52',
        'long_name' => 'Na Knížecí - Waltrovka - Jinonice',
        'type' => Vehicle::TROLLEYBUS,
        'color' => '80166F',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L58',
        'short_name' => '58',
        'long_name' => 'Palmovka - Letňany - Čakovice - Miškovice',
        'type' => Vehicle::TROLLEYBUS,
        'color' => '80166F',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L135',
        'short_name' => '135',
        'long_name' => 'Florenc - Chodov',
        'type' => Vehicle::BUS,
        'color' => '007DA8',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L136',
        'short_name' => '136',
        'long_name' => 'Sídliště Čakovice - Jižní Město',
        'type' => Vehicle::BUS,
        'color' => '007DA8',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L49',
        'short_name' => 'LD',
        'long_name' => 'Petřín LD - Újezd LD',
        'type' => Vehicle::FUNICULAR,
        'color' => 'C9D022',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L1801',
        'short_name' => 'P1',
        'long_name' => 'Sedlec - Zámky',
        'type' => Vehicle::FERRY,
        'color' => '00B3CB',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L1001',
        'short_name' => 'S1',
        'long_name' => 'Praha - Český Brod - Poříčany - Kolín',
        'type' => Vehicle::TRAIN,
        'color' => '251E62',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
    [
        'gtfs_id' => 'L1007',
        'short_name' => 'S7',
        'long_name' => 'Praha - Řevnice - Beroun',
        'type' => Vehicle::TRAIN,
        'color' => '251E62',
        'created_at' => '2026-12-15T09:40:00+01:00',
    ],
];

foreach($routes as $route) {
    TransportRoute::new($route)->save();
}
