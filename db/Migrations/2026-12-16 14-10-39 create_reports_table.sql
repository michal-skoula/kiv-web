-- Migration name: 2026-12-16 14-10-39 create_reports_table.sql

-- START UP MIGRATION BLOCK --

create table reports (
    id          integer     primary key autoincrement,
    user_id     integer     not null,
    category_id integer     not null,
    stop_id     integer     not null,
    status      varchar     not null,
    description text        not null,
    created_at  timestamp   not null,

    constraint reports_fk_user foreign key (user_id) references users,
    constraint reports_fk_category foreign key (category_id) references categories,
    constraint reports_fk_stop foreign key (stop_id) references stops
);

create index reports_idx_user_id on reports(user_id);
create index reports_idx_category_id on reports(category_id);
create index reports_idx_stop_id on reports(stop_id);


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table reports;

-- END DOWN MIGRATION BLOCK --