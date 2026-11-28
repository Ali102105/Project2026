USE laravel;

CREATE TABLE IF NOT EXISTS Contact
(
    Id INT NOT NULL AUTO_INCREMENT,
    Straat VARCHAR(100) NOT NULL,
    Huisnummer VARCHAR(10) NOT NULL,
    Postcode VARCHAR(10) NOT NULL,
    Stad VARCHAR(100) NOT NULL,
    IsActief BIT NOT NULL DEFAULT 1,
    Opmerking VARCHAR(250) NULL,
    DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
    DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
        ON UPDATE CURRENT_TIMESTAMP(6),

    PRIMARY KEY (Id)
);

INSERT INTO Contact
    (Id, Straat, Huisnummer, Postcode, Stad)
VALUES
    (1, 'Van Gilslaan', '34', '1045CB', 'Hilvarenbeek'),
    (2, 'Den Dolderpad', '2', '1067RC', 'Utrecht'),
    (3, 'Fredo Raalteweg', '257', '1236OP', 'Nijmegen'),
    (4, 'Bertrand Russellhof', '21', '2034AP', 'Den Haag'),
    (5, 'Leon van Bonstraat', '213', '145XC', 'Lunteren'),
    (6, 'Bea van Lingenlaan', '234', '2197FG', 'Sint Pancras');

ALTER TABLE Leverancier
ADD COLUMN ContactId INT NULL;

UPDATE Leverancier
SET ContactId = Id
WHERE Id BETWEEN 1 AND 6;

ALTER TABLE Leverancier
MODIFY ContactId INT NOT NULL;

ALTER TABLE Leverancier
ADD CONSTRAINT FK_Leverancier_Contact
FOREIGN KEY (ContactId)
REFERENCES Contact(Id);

ALTER TABLE Product
MODIFY Opmerking VARCHAR(250) NULL;

ALTER TABLE Magazijn
MODIFY Opmerking VARCHAR(250) NULL;

ALTER TABLE Allergeen
MODIFY Opmerking VARCHAR(250) NULL;

ALTER TABLE ProductPerAllergeen
MODIFY Opmerking VARCHAR(250) NULL;

ALTER TABLE ProductPerLeverancier
MODIFY Opmerking VARCHAR(250) NULL;

ALTER TABLE Leverancier
MODIFY Opmerking VARCHAR(250) NULL;