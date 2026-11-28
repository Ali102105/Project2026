USE laravel;

DROP PROCEDURE IF EXISTS SP_GetLeveranciersPagination;

DELIMITER $$

CREATE PROCEDURE SP_GetLeveranciersPagination(
    IN p_Limit INT,
    IN p_Offset INT
)
BEGIN
    SELECT
        Id,
        Naam,
        ContactPersoon,
        LeverancierNummer,
        Mobiel
    FROM Leverancier
    ORDER BY Id ASC
    LIMIT p_Limit OFFSET p_Offset;
END$$

DELIMITER ;