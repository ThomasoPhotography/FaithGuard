SET NAMES utf8mb4;

ALTER TABLE rooms
    ADD COLUMN slug VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NULL;

UPDATE rooms
SET slug = CASE id
    WHEN 1 THEN 'sacred-scripture'
    WHEN 2 THEN 'the-sacraments'
    WHEN 3 THEN 'prayer-and-devotion'
    WHEN 4 THEN 'church-teaching'
    WHEN 5 THEN 'the-saints'
    WHEN 6 THEN 'liturgy-and-seasons'
    WHEN 7 THEN 'moral-life'
    WHEN 8 THEN 'community-and-mission'
    ELSE NULL
END;

ALTER TABLE rooms
    MODIFY COLUMN slug VARCHAR(100) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    ADD UNIQUE KEY uq_rooms_slug (slug);
