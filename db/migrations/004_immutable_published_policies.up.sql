DELIMITER //

CREATE TRIGGER trg_policies_immutable_update
BEFORE UPDATE ON policies
FOR EACH ROW
BEGIN
    IF OLD.status = 'published' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Published policy versions are immutable';
    END IF;
END//

CREATE TRIGGER trg_policies_immutable_delete
BEFORE DELETE ON policies
FOR EACH ROW
BEGIN
    IF OLD.status = 'published' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Published policy versions cannot be deleted';
    END IF;
END//

DELIMITER ;
