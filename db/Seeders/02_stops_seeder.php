<?php

/**
 * 20 real PID stops along metro lines A, B, C and tram line 22, ids 1 to 20 in this order.
 * 03_reports_seeder.php points at these ids.
 *
 * Taken from the PID GTFS feed (stops.txt): gtfs_id is the stop's platform id there,
 * lat and lon are its coordinates. The feed has no URLs for these stops.
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Models\Stop;
use Core\Facades\App;
use Core\Routing\Objects\File;

// Keys are column names and values are in database format, the same as a row coming out of SELECT.
$stops = [
    [
        'gtfs_id' => 'U1040Z102P',
        'name' => 'Anděl',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.070001',
        'lon' => '14.403957',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U689Z102P',
        'name' => 'Florenc',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.090410',
        'lon' => '14.437660',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U142Z102P',
        'name' => 'Hlavní nádraží',
        'info' => 'Metro C, bezbariérový přístup',
        'url' => null,
        'lat' => '50.083515',
        'lon' => '14.434089',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U190Z102P',
        'name' => 'I. P. Pavlova',
        'info' => 'Metro C, bezbariérový přístup',
        'url' => null,
        'lat' => '50.074328',
        'lon' => '14.430220',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U237Z102P',
        'name' => 'Karlovo náměstí',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.074534',
        'lon' => '14.417070',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U361Z1P',
        'name' => 'Malostranské náměstí',
        'info' => 'Tramvaj 22, bezbariérový přístup',
        'url' => null,
        'lat' => '50.087978',
        'lon' => '14.404328',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U476Z102P',
        'name' => 'Náměstí Míru',
        'info' => 'Metro A, bez bezbariérového přístupu',
        'url' => null,
        'lat' => '50.075411',
        'lon' => '14.439105',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U539Z102P',
        'name' => 'Národní třída',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.079944',
        'lon' => '14.420440',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U529Z102P',
        'name' => 'Palmovka',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.103837',
        'lon' => '14.474595',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U921Z102P',
        'name' => 'Želivského',
        'info' => 'Metro A, bez bezbariérového přístupu',
        'url' => null,
        'lat' => '50.078355',
        'lon' => '14.475556',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U1072Z102P',
        'name' => 'Můstek',
        'info' => 'Metro A, bezbariérový přístup',
        'url' => null,
        'lat' => '50.083591',
        'lon' => '14.424664',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U400Z122P',
        'name' => 'Muzeum',
        'info' => 'Metro C, bezbariérový přístup',
        'url' => null,
        'lat' => '50.080291',
        'lon' => '14.430980',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U321Z102P',
        'name' => 'Dejvická',
        'info' => 'Metro A, bezbariérový přístup',
        'url' => null,
        'lat' => '50.100539',
        'lon' => '14.393161',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U703Z102P',
        'name' => 'Staroměstská',
        'info' => 'Metro A, bez bezbariérového přístupu',
        'url' => null,
        'lat' => '50.088309',
        'lon' => '14.417708',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U480Z102P',
        'name' => 'Náměstí Republiky',
        'info' => 'Metro B, bez bezbariérového přístupu',
        'url' => null,
        'lat' => '50.088716',
        'lon' => '14.430621',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U458Z102P',
        'name' => 'Smíchovské nádraží',
        'info' => 'Metro B, bezbariérový přístup',
        'url' => null,
        'lat' => '50.061295',
        'lon' => '14.409241',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U527Z102P',
        'name' => 'Vyšehrad',
        'info' => 'Metro C, bezbariérový přístup',
        'url' => null,
        'lat' => '50.063171',
        'lon' => '14.430488',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U115Z102P',
        'name' => 'Nádraží Holešovice',
        'info' => 'Metro C, bezbariérový přístup',
        'url' => null,
        'lat' => '50.108964',
        'lon' => '14.439976',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U598Z1P',
        'name' => 'Pražský hrad',
        'info' => 'Tramvaj 22, bezbariérový přístup',
        'url' => null,
        'lat' => '50.093315',
        'lon' => '14.397963',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
    [
        'gtfs_id' => 'U391Z2P',
        'name' => 'Vršovické náměstí',
        'info' => 'Tramvaj 22, bezbariérový přístup',
        'url' => null,
        'lat' => '50.069035',
        'lon' => '14.454879',
        'created_at' => '2026-12-15T09:30:00+01:00',
    ],
];

$photos = ['foto-1.jpg', 'foto-7.jpg', 'foto-8.jpg', 'foto-6.jpg'];

$directory = App::paths()->getUploadsDir();
if(! is_dir($directory)) {
    mkdir($directory, 0755, recursive: true);
}

foreach($stops as $i => $stop) {
    $destination = App::paths()->getUploadFile(bin2hex(random_bytes(8)) . '.jpg');
    copy(__DIR__ . '/images/' . $photos[$i % count($photos)], $destination);

    Stop::new([...$stop, 'image' => File::retrieve($destination)])->save();
}
