-- Migration name: 2026-12-16 14-30-00 add_image_to_stops_table.sql

-- START UP MIGRATION BLOCK --

alter table stops add column image text;


-- END UP MIGRATION BLOCK --

-- START DOWN MIGRATION BLOCK --

alter table stops drop column image;

-- END DOWN MIGRATION BLOCK --
