-- Migration name: 2026-12-15 21-50-35 create_routes_table.sql

-- START UP MIGRATION BLOCK --

create table routes (
    id          integer     primary key autoincrement,
    gtfs_id     text        not null unique,
    short_name  varchar     not null,
    long_name   varchar,
    type        integer     not null,
    color       varchar     not null,
    created_at  timestamp   not null
);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table routes;

-- END DOWN MIGRATION BLOCK --