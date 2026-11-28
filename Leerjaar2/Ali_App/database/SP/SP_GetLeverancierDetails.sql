USE laravel;

DROP PROCEDURE IF EXISTS SP_GetLeverancierDetails;

DELIMITER $$

CREATE PROCEDURE SP_GetLeverancierDetails(
    IN p_Id INT
)
BEGIN
    SELECT
        L.Id,
        L.Naam,
        L.ContactPersoon,
        L.LeverancierNummer,
        L.Mobiel,
        C.Straat,
        C.Huisnummer,
        C.Postcode,
        C.Stad
    FROM Leverancier AS L
    INNER JOIN Contact AS C
        ON L.ContactId = C.Id
    WHERE L.Id = p_Id;
END$$

DELIMITER ;