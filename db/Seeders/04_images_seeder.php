<?php

use App\Models\Image;
use Core\Facades\App;
use Core\Routing\Objects\File;

$images = [
    ['report_id' => 1, 'source' => 'foto-1.jpg', 'created_at' => '2026-11-21T02:41:00+01:00'],
    ['report_id' => 1, 'source' => 'foto-1.jpg', 'created_at' => '2026-11-21T02:41:00+01:00'],
    ['report_id' => 2, 'source' => 'foto-2.jpg', 'created_at' => '2026-11-21T22:18:00+01:00'],
    ['report_id' => 4, 'source' => 'foto-6.jpg', 'created_at' => '2026-11-23T15:23:00+01:00'],
    ['report_id' => 5, 'source' => 'foto-4.jpg', 'created_at' => '2026-11-24T10:51:00+01:00'],
    ['report_id' => 5, 'source' => 'foto-4.jpg', 'created_at' => '2026-11-24T10:51:00+01:00'],
    ['report_id' => 8, 'source' => 'foto-8.jpg', 'created_at' => '2026-11-26T22:57:00+01:00'],
    ['report_id' => 9, 'source' => 'foto-1.jpg', 'created_at' => '2026-11-27T18:53:00+01:00'],
    ['report_id' => 13, 'source' => 'foto-6.jpg', 'created_at' => '2026-12-01T02:47:00+01:00'],
    ['report_id' => 17, 'source' => 'foto-1.jpg', 'created_at' => '2026-12-04T10:33:00+01:00'],
    ['report_id' => 20, 'source' => 'foto-4.jpg', 'created_at' => '2026-12-06T22:51:00+01:00'],
    ['report_id' => 25, 'source' => 'foto-1.jpg', 'created_at' => '2026-12-11T01:41:00+01:00'],
    ['report_id' => 26, 'source' => 'foto-2.jpg', 'created_at' => '2026-12-11T22:06:00+01:00'],
    ['report_id' => 27, 'source' => 'foto-6.jpg', 'created_at' => '2026-12-12T17:08:00+01:00'],
    ['report_id' => 29, 'source' => 'foto-4.jpg', 'created_at' => '2026-12-14T09:03:00+01:00'],
];

$directory = App::paths()->getUploadsDir();
if(! is_dir($directory)) {
    mkdir($directory, 0755, recursive: true);
}

foreach($images as $image) {
    $destination = App::paths()->getUploadFile(bin2hex(random_bytes(8)) . '.jpg');
    copy(__DIR__ . '/images/' . $image['source'], $destination);

    Image::new([
        'report_id' => $image['report_id'],
        'file' => File::retrieve($destination),
        'created_at' => $image['created_at'],
    ])->save();
}
