-- Migration name: 2026-12-16 14-20-00 create_images_table.sql

-- START UP MIGRATION BLOCK --

create table images (
    id          integer     primary key autoincrement,
    report_id   integer     not null,
    file        text        not null,
    created_at  timestamp   not null,

    constraint images_fk_report foreign key (report_id) references reports on delete cascade
);

create index images_idx_report_id on images(report_id);


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

drop table images;

-- END DOWN MIGRATION BLOCK --
