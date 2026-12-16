-- Migration name: 2026-12-16 14-25-00 create_comments_table.sql

-- START UP MIGRATION BLOCK --

create table comments (
    id          integer     primary key autoincrement,
    report_id   integer     not null,
    user_id     integer     not null,
    body        text        not null,
    created_at  timestamp   not null,

    constraint comments_fk_report foreign key (report_id) references reports on delete cascade,
    constraint comments_fk_user foreign key (user_id) references users
);

create index comments_idx_report_id on comments(report_id);
create index comments_idx_user_id on comments(user_id);


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table comments;

-- END DOWN MIGRATION BLOCK --
