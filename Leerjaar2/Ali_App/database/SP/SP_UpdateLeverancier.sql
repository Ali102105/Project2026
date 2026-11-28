USE laravel;

DROP PROCEDURE IF EXISTS SP_UpdateLeverancier;

DELIMITER $$

CREATE PROCEDURE SP_UpdateLeverancier(
    IN p_Id INT,
    IN p_Naam VARCHAR(50),
    IN p_ContactPersoon VARCHAR(50),
    IN p_LeverancierNummer VARCHAR(11),
    IN p_Mobiel VARCHAR(11),
    IN p_Straat VARCHAR(100),
    IN p_Huisnummer VARCHAR(10),
    IN p_Postcode VARCHAR(10),
    IN p_Stad VARCHAR(100)
)
BEGIN
    UPDATE Leverancier AS L
    INNER JOIN Contact AS C
        ON L.ContactId = C.Id
    SET
        L.Naam = p_Naam,
        L.ContactPersoon = p_ContactPersoon,
        L.LeverancierNummer = p_LeverancierNummer,
        L.Mobiel = p_Mobiel,
        L.DatumGewijzigd = NOW(6),
        C.Straat = p_Straat,
        C.Huisnummer = p_Huisnummer,
        C.Postcode = p_Postcode,
        C.Stad = p_Stad,
        C.DatumGewijzigd = NOW(6)
    WHERE L.Id = p_Id;
END$$

DELIMITER ;