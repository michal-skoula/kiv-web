-- Migration name: 2026-12-16 14-35-00 add_is_disabled_to_users_table.sql

-- START UP MIGRATION BLOCK --

alter table users add column is_disabled integer not null default 0;


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

alter table users drop column is_disabled;

-- END DOWN MIGRATION BLOCK --
