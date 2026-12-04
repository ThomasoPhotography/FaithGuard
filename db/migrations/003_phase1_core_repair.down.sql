ALTER TABLE policies
    DROP FOREIGN KEY fk_policies_creator,
    DROP KEY idx_policies_slug_status_version,
    DROP CONSTRAINT chk_policies_status,
    DROP COLUMN created_at,
    DROP COLUMN created_by,
    DROP COLUMN body,
    DROP COLUMN title;

ALTER TABLE questionnaire_attempts
    DROP CONSTRAINT chk_questionnaire_attempt_number;

ALTER TABLE room_progress
    DROP CONSTRAINT chk_room_progress_status;

ALTER TABLE users
    DROP CONSTRAINT chk_users_preferred_book,
    DROP CONSTRAINT chk_users_is_active;
