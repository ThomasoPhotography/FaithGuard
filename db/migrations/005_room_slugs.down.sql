ALTER TABLE rooms
    DROP INDEX uq_rooms_slug,
    DROP COLUMN slug;
