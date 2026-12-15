-- Migration name: 2026-12-15 15-05-42 create_stops_table.sql

-- START UP MIGRATION BLOCK --

create table stops (
    id          integer     primary key autoincrement,
    gtfs_id     text        not null,
    name        varchar     not null,
    info        text,
    url         text,
    lat         varchar     not null,
    lon         varchar     not null,
    created_at  timestamp   not null
);

create unique index stops_uq_gtfs_id on stops(gtfs_id);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table stops;

-- END DOWN MIGRATION BLOCK --