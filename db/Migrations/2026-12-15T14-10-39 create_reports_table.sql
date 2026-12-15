-- Migration name: 2026-12-15T14-10-39 create_reports_table.sql

-- START UP MIGRATION BLOCK --

create table reports (
    id          integer     primary key autoincrement,
    user_id     integer     not null,
    category_id integer     not null,
    status      varchar     not null,
    description text        not null,
    created_at  timestamp   not null,

    constraint reports_fk_user foreign key (user_id) references users,
    constraint reports_fk_category foreign key (category_id) references categories

);

create index reports_user_id_index on reports(user_id);

-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

-- Dropping the table also drops its indexes.
drop table reports;

-- END DOWN MIGRATION BLOCK --