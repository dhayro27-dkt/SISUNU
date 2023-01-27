/*ACTUALIZAR TRIGGER CUANDO DEPOSITS FUE CREADO*/
DELIMITER //
CREATE TRIGGER log_insert_cd BEFORE INSERT ON deposits 
FOR EACH ROW BEGIN
	IF NEW.collection_detail_id IS NOT NULL THEN
		UPDATE collection_details SET state = 2 WHERE id = NEW.collection_detail_id;
	END IF;
END//
DELIMITER ;


/*APLICAR TRIGGER DESPUES DE QUE DEPOSITS FUE ACTUALIZADO*/
DELIMITER //
CREATE TRIGGER log_update_cd BEFORE UPDATE ON deposits 
FOR EACH ROW BEGIN
IF OLD.collection_detail_id IS NOT NULL AND NEW.collection_detail_id IS NULL THEN
	UPDATE collection_details SET state = 1 WHERE id = OLD.collection_detail_id;
ELSEIF NEW.collection_detail_id IS NOT NULL AND OLD.collection_detail_id IS NULL THEN
	UPDATE collection_details SET state = 2 WHERE id = NEW.collection_detail_id;
END IF;
END//
DELIMITER ;


/*APLICAR TRIGGER DESPUES DE QUE COLLECTION_DETAILS FUE ACTUALIZADO*/
DELIMITER //
CREATE TRIGGER log_update_collection BEFORE UPDATE ON collection_details 
FOR EACH ROW BEGIN
	DECLARE IdCollection INT DEFAULT 0;
    SET IdCollection = OLD.collection_id; 	
    
	IF NEW.STATE <> 1 THEN
		UPDATE collections SET total_validated = total_validated + 1 WHERE id = IdCollection;
	ELSEIF OLD.STATE <> 1 THEN
		UPDATE collections SET total_validated = total_validated - 1 WHERE id = IdCollection;
    END IF;
END//
DELIMITER ;