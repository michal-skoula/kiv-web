<?php

/**
 * Demo accounts, one per role. The password for all of them is `password`.
 *
 * Runs before 01_posts_seeder.php, whose posts belong to these users (ids 1, 2, 3).
 * Run by `php db/seed.php`, which has to bootstrap the app before requiring this file.
 */

use App\Models\User;

// Values are in database format, the same as a row coming out of SELECT:
// password as a bcrypt hash, role as its UserRole access level, dates as ISO 8601 strings.
$users = [
    // name, email, password, role, created_at
    ['Admin', 'admin@example.com', '$2y$12$8n5Sxo4zvdVQQBrisi7..e4k8kdoJXndOvArmsLeU7ra54iGZM6z.', 30, '2026-12-14T16:00:00+01:00'],
    ['Dispatcher', 'dispatcher@example.com', '$2y$12$Zn.VNZS3UcqzKbdg36vbIOhnj6qZh.64vf5UjayPOFV8cM8KTLjIi', 20, '2026-12-14T16:00:00+01:00'],
    ['Reporter', 'reporter@example.com', '$2y$12$xvbRJjCkF7W.ci0Dl8ziFOGLYDI5T5rlUnDTcIYmgw4yw6wYFkJru', 10, '2026-12-14T16:00:00+01:00'],
];

foreach($users as $user) {
    User::new([
        'name' => $user[0],
        'email' => $user[1],
        'password' => $user[2],
        'role' => $user[3],
        'created_at' => $user[4],
    ])->save();
}
