-- Migration name: 2026-12-14T16-04-16 create_users_table.sql

-- START UP MIGRATION BLOCK --

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    -- NOCASE so that `Foo@x.cz` and `foo@x.cz` can't both register.
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    -- bcrypt hash from password_hash(), never the plain password.
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'reporter',
    created_at TEXT NOT NULL
);

-- Demo accounts, one per role. The password for all of them is `password`.
INSERT INTO users (name, email, password, role, created_at) VALUES
    ('Admin', 'admin@example.com', '$2y$12$8n5Sxo4zvdVQQBrisi7..e4k8kdoJXndOvArmsLeU7ra54iGZM6z.', 'admin', '2026-12-14T16:00:00+01:00'),
    ('Dispatcher', 'dispatcher@example.com', '$2y$12$Zn.VNZS3UcqzKbdg36vbIOhnj6qZh.64vf5UjayPOFV8cM8KTLjIi', 'dispatcher', '2026-12-14T16:00:00+01:00'),
    ('Reporter', 'reporter@example.com', '$2y$12$xvbRJjCkF7W.ci0Dl8ziFOGLYDI5T5rlUnDTcIYmgw4yw6wYFkJru', 'reporter', '2026-12-14T16:00:00+01:00');

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

DROP TABLE users;

-- END DOWN MIGRATION BLOCK --
