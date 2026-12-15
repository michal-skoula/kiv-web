-- Migration name: 2026-12-14T16-04-16 create_users_table.sql

-- START UP MIGRATION BLOCK --

CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    -- NOCASE so that `Foo@x.cz` and `foo@x.cz` can't both register.
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    -- bcrypt hash from password_hash()
    password TEXT NOT NULL,
    role INTEGER NOT NULL DEFAULT 10,
    created_at TEXT NOT NULL
);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

DROP TABLE users;

-- END DOWN MIGRATION BLOCK --
