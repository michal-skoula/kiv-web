-- Migration name: 2026-12-16 14-40-00 create_route_stops_table.sql

-- START UP MIGRATION BLOCK --

create table route_stops (
    id          integer     primary key autoincrement,
    route_id    integer     not null,
    stop_id     integer     not null,
    position    integer     not null,

    constraint route_stops_fk_route foreign key (route_id) references routes on delete cascade,
    constraint route_stops_fk_stop foreign key (stop_id) references stops on delete cascade,
    constraint route_stops_uq_route_position unique (route_id, position)
);

create index route_stops_idx_stop_id on route_stops(stop_id);


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table route_stops;

-- END DOWN MIGRATION BLOCK --
