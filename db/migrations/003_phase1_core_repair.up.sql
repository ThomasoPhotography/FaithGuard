SET NAMES utf8mb4;

ALTER TABLE users
    ADD CONSTRAINT chk_users_is_active CHECK (is_active IN (0, 1)),
    ADD CONSTRAINT chk_users_preferred_book CHECK (preferred_book IN (
        'Genesis','Exodus','Leviticus','Numbers','Deuteronomy','Joshua','Judges','Ruth',
        '1 Samuel','2 Samuel','1 Kings','2 Kings','1 Chronicles','2 Chronicles','Ezra',
        'Nehemiah','Tobit','Judith','Esther','1 Maccabees','2 Maccabees','Job','Psalms',
        'Proverbs','Ecclesiastes','Song of Songs','Wisdom','Sirach','Isaiah','Jeremiah',
        'Lamentations','Baruch','Ezekiel','Daniel','Hosea','Joel','Amos','Obadiah','Jonah',
        'Micah','Nahum','Habakkuk','Zephaniah','Haggai','Zechariah','Malachi','Matthew',
        'Mark','Luke','John','Acts','Romans','1 Corinthians','2 Corinthians','Galatians',
        'Ephesians','Philippians','Colossians','1 Thessalonians','2 Thessalonians','1 Timothy',
        '2 Timothy','Titus','Philemon','Hebrews','James','1 Peter','2 Peter','1 John','2 John',
        '3 John','Jude','Revelation'
    ));

ALTER TABLE room_progress
    ADD CONSTRAINT chk_room_progress_status CHECK (status IN ('in_progress', 'completed'));

ALTER TABLE questionnaire_attempts
    ADD CONSTRAINT chk_questionnaire_attempt_number CHECK (attempt_number BETWEEN 1 AND 2);

ALTER TABLE policies
    ADD COLUMN title VARCHAR(200) NOT NULL DEFAULT '',
    ADD COLUMN body MEDIUMTEXT NULL,
    ADD COLUMN created_by BIGINT UNSIGNED NULL,
    ADD COLUMN created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ADD KEY idx_policies_slug_status_version (slug, status, version),
    ADD CONSTRAINT chk_policies_status CHECK (status IN ('draft', 'published', 'archived')),
    ADD CONSTRAINT fk_policies_creator FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL;
