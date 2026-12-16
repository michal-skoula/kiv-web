<?php

/**
 * Demo accounts: one per role, plus two more reporters, a second technician and a disabled reporter.
 * Each password is the part of the email before the @, ex. `admin@example.com` logs in with `admin`.
 *
 * Runs first, the reports seeder points at these ids (1 to 8).
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Enums\Role;
use App\Models\User;

function bcrypt(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Keys are column names and values are in database format, the same as a row coming out of SELECT:
// password as a bcrypt hash, dates as ISO 8601 strings. Enums can be given as the case itself.
$users = [
    [
        'name' => 'Administrátor',
        'email' => 'admin@example.com',
        'password' => bcrypt('admin'),
        'role' => Role::Admin,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Dispečer',
        'email' => 'dispatcher@example.com',
        'password' => bcrypt('dispatcher'),
        'role' => Role::Dispatcher,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Oznamovatel',
        'email' => 'reporter@example.com',
        'password' => bcrypt('reporter'),
        'role' => Role::Reporter,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Jana Nováková',
        'email' => 'jana.novakova@example.com',
        'password' => bcrypt('jana.novakova'),
        'role' => Role::Reporter,
        'created_at' => '2026-12-14T17:30:00+01:00',
    ],
    [
        'name' => 'Petr Dvořák',
        'email' => 'petr.dvorak@example.com',
        'password' => bcrypt('petr.dvorak'),
        'role' => Role::Reporter,
        'created_at' => '2026-12-14T18:05:00+01:00',
    ],
    [
        'name' => 'Technik',
        'email' => 'technician@example.com',
        'password' => bcrypt('technician'),
        'role' => Role::Technician,
        'created_at' => '2026-12-14T16:00:00+01:00',
    ],
    [
        'name' => 'Tomáš Král',
        'email' => 'tomas.kral@example.com',
        'password' => bcrypt('tomas.kral'),
        'role' => Role::Technician,
        'created_at' => '2026-12-14T16:10:00+01:00',
    ],
    [
        'name' => 'Karel Vávra',
        'email' => 'karel.vavra@example.com',
        'password' => bcrypt('karel.vavra'),
        'role' => Role::Reporter,
        'is_disabled' => true,
        'created_at' => '2026-12-14T19:20:00+01:00',
    ],
];

foreach($users as $user) {
    User::new($user)->save();
}
