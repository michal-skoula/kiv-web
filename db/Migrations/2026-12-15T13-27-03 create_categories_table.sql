-- Migration name: 2026-12-15T13-27-03 create_categories_table.sql

-- START UP MIGRATION BLOCK --

create table categories (
    id integer primary key autoincrement,
    name varchar not null unique,
    created_at timestamp not null
);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table categories;

-- END DOWN MIGRATION BLOCK --