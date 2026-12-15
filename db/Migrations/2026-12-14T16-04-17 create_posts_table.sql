-- Migration name: 2026-12-14T16-04-17 create_posts_table.sql

-- START UP MIGRATION BLOCK --

CREATE TABLE posts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    -- Author. Runs after the users migration, so the table it points at exists.
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    title TEXT NOT NULL,
    body TEXT,
    status TEXT NOT NULL,
    is_pinned INTEGER NOT NULL DEFAULT 0,
    view_count INTEGER NOT NULL DEFAULT 0,
    tags TEXT NOT NULL DEFAULT '[]',
    created_at TEXT NOT NULL,
    published_at TEXT
);

-- Loading a user's posts filters on user_id, so index it like any foreign key.
CREATE INDEX posts_user_id_index ON posts(user_id);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

DROP TABLE posts;

-- END DOWN MIGRATION BLOCK --
