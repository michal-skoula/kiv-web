<?php

/**
 * Demo accounts: one per role, plus two more reporters. The password for all of them is `password`.
 *
 * Runs first, the posts and reports seeders point at these ids (1 to 5).
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Enums\UserRole;
use App\Models\User;

// Keys are column names and values are in database format, the same as a row coming out of SELECT:
// password as a bcrypt hash, dates as ISO 8601 strings. Enums can be given as the case itself.
$users = [
    [
        'name' => 'Administrátor',
        'email' => 'admin@example.com',
        'password' => '$2y$12$8n5Sxo4zvdVQQBrisi7..e4k8kdoJXndOvArmsLeU7ra54iGZM6z.',
        'role' => UserRole::ADMIN,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Dispečer',
        'email' => 'dispatcher@example.com',
        'password' => '$2y$12$Zn.VNZS3UcqzKbdg36vbIOhnj6qZh.64vf5UjayPOFV8cM8KTLjIi',
        'role' => UserRole::DISPATCHER,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Oznamovatel',
        'email' => 'reporter@example.com',
        'password' => '$2y$12$xvbRJjCkF7W.ci0Dl8ziFOGLYDI5T5rlUnDTcIYmgw4yw6wYFkJru',
        'role' => UserRole::REPORTER,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Jana Nováková',
        'email' => 'jana.novakova@example.com',
        'password' => '$2y$12$G.OxOCV/C.oXp87dJ/UhX.8RenEt8gOfCBbt/am9FSNHNFBbAJ7ee',
        'role' => UserRole::REPORTER,
        'created_at' => '2026-12-14T17:30:00+01:00',
    ],
    [
        'name' => 'Petr Dvořák',
        'email' => 'petr.dvorak@example.com',
        'password' => '$2y$12$Ra0j8HSMpmk/v6ouWUYs4uHu9duTtgiH5nRqsFtP7zvIAsan1xT/2',
        'role' => UserRole::REPORTER,
        'created_at' => '2026-12-14T18:05:00+01:00',
    ],
];

foreach($users as $user) {
    User::new($user)->save();
}
