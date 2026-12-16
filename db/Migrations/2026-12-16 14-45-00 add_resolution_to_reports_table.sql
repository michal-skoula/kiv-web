-- Migration name: 2026-12-16 14-45-00 add_resolution_to_reports_table.sql

-- START UP MIGRATION BLOCK --

alter table reports add column resolved_by integer references users;
alter table reports add column resolved_at timestamp;
alter table reports add column resolution text;


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

alter table reports drop column resolution;
alter table reports drop column resolved_at;
alter table reports drop column resolved_by;

-- END DOWN MIGRATION BLOCK --
