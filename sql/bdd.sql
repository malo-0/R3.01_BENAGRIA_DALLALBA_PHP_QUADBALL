DROP DATABASE IF EXISTS Projet_PHP;
CREATE DATABASE Projet_PHP CHARACTER SET utf8mb4;
USE Projet_PHP;

CREATE TABLE Joueur (
    numLicence    VARCHAR(20) PRIMARY KEY,
    nom           VARCHAR(50) NOT NULL,
    prenom        VARCHAR(50) NOT NULL,
    poste         ENUM('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur') NOT NULL,
    statut        ENUM('Actif', 'Blesse', 'Suspendu', 'Absent') NOT NULL DEFAULT 'Actif',
    dateNaissance DATE NOT NULL,
    taille        INT NOT NULL,   -- en cm
    poids         INT NOT NULL    -- en kg
);

CREATE TABLE Rencontre (
    idRencontre      INT AUTO_INCREMENT PRIMARY KEY,
    dateHeure        DATETIME NOT NULL,
    nomEquipeAdverse VARCHAR(100) NOT NULL,
    lieuDeRencontre  ENUM('Domicile', 'Exterieur') NOT NULL,
    adressePostale   VARCHAR(255) NOT NULL,
    resultat         ENUM('Victoire', 'Defaite', 'Nul'),   -- vide tant que non joué
    feuilleDeMatch   BOOLEAN NOT NULL DEFAULT FALSE        -- feuille validée ?
);

CREATE TABLE Commentaire (
    idCommentaire   INT AUTO_INCREMENT,
    numLicence      VARCHAR(20) NOT NULL,
    dateCommentaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    texte           TEXT NOT NULL,
    PRIMARY KEY (idCommentaire, numLicence),
    FOREIGN KEY (numLicence) REFERENCES Joueur(numLicence) ON DELETE CASCADE
);

CREATE TABLE Participer (
    numLicence  VARCHAR(20),
    idRencontre INT,
    titulaire   BOOLEAN NOT NULL,
    posteOccupe ENUM('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur') NOT NULL,
    evaluation  INT CHECK (evaluation BETWEEN 1 AND 5),    -- vide avant le match
    PRIMARY KEY (numLicence, idRencontre),
    FOREIGN KEY (numLicence) REFERENCES Joueur(numLicence),
    FOREIGN KEY (idRencontre) REFERENCES Rencontre(idRencontre)
);

-- Les 4 derniers (LIC013 à LIC016) n'ont aucune participation pour tester la suppression
INSERT INTO Joueur VALUES
('LIC001', 'Potter',     'Harry',     'Attrapeur',  'Actif',    '1980-07-31', 175, 68),
('LIC002', 'Weasley',    'Ron',       'Gardien',    'Actif',    '1980-03-01', 185, 76),
('LIC003', 'Bell',       'Katie',     'Poursuiveur','Actif',    '1978-11-15', 168, 59),
('LIC004', 'Spinnet',    'Alicia',    'Poursuiveur','Actif',    '1978-05-04', 170, 61),
('LIC005', 'Johnson',    'Angelina',  'Poursuiveur','Actif',    '1977-10-24', 172, 62),
('LIC006', 'Weasley',    'Fred',      'Batteur',    'Actif',    '1978-04-01', 178, 74),
('LIC007', 'Weasley',    'George',    'Batteur',    'Blesse',   '1978-04-01', 178, 74),
('LIC008', 'Weasley',    'Ginny',     'Poursuiveur','Actif',    '1981-08-11', 165, 55),
('LIC009', 'Malefoy',    'Drago',     'Attrapeur',  'Suspendu', '1980-06-05', 180, 70),
('LIC010', 'Chang',      'Cho',       'Attrapeur',  'Absent',   '1979-09-07', 166, 54),
('LIC011', 'Diggory',    'Cedric',    'Attrapeur',  'Actif',    '1977-10-01', 183, 77),
('LIC012', 'Wood',       'Olivier',   'Gardien',    'Actif',    '1976-08-12', 182, 79),
-- Sans aucune rencontre (tests suppression / composition)
('LIC013', 'Granger',    'Hermione',  'Poursuiveur','Actif',    '1979-09-19', 165, 54),
('LIC014', 'Lovegood',   'Luna',      'Attrapeur',  'Absent',   '1981-02-13', 167, 52),
('LIC015', 'Londubat',   'Neville',   'Batteur',    'Blesse',   '1980-07-30', 177, 73),
('LIC016', 'Rogue',      'Severus',   'Gardien',    'Suspendu', '1960-01-09', 186, 82);

-- Rencontres :
-- 1 : match passé, feuille validée, résultat renseigné (notes présentes)
-- 2 : match passé, résultat NULL (pour tester "Saisir le résultat d'un match joué")
-- 3 & 4 : matchs à venir (pour tester composition, modif, suppression, vérif effectif)
INSERT INTO Rencontre VALUES
(1, '2026-11-14 14:30:00', 'Serpentard HC',      'Domicile',  'Terrain de Quidditch de Poudlard, Écosse', 'Victoire', TRUE),
(2, '2026-12-19 16:00:00', 'Serdaigle Quidditch', 'Exterieur', 'Stade Nord de Poudlard, Écosse',           NULL,       TRUE),
(3, '2027-02-06 15:00:00', 'Poufsouffle Club',    'Domicile',  'Terrain de Quidditch de Poudlard, Écosse', NULL,       FALSE),
(4, '2027-03-20 17:00:00', 'Puddlemere United',   'Exterieur', 'Stade de Puddlemere, Angleterre',          NULL,       FALSE);

-- Match 1 : 7 titulaires + 1 remplaçant (évaluations renseignées)
INSERT INTO Participer VALUES
('LIC012', 1, TRUE,  'Gardien',     5),
('LIC003', 1, TRUE,  'Poursuiveur', 4),
('LIC004', 1, TRUE,  'Poursuiveur', 4),
('LIC005', 1, TRUE,  'Poursuiveur', 5),
('LIC006', 1, TRUE,  'Batteur',     4),
('LIC007', 1, TRUE,  'Batteur',     3),
('LIC001', 1, TRUE,  'Attrapeur',   5),
('LIC008', 1, FALSE, 'Poursuiveur', 4);

-- Match 2 : match joué sans résultat encore saisi (évaluations partielles / à compléter)
INSERT INTO Participer VALUES
('LIC002', 2, TRUE,  'Gardien',     3),
('LIC003', 2, TRUE,  'Poursuiveur', 4),
('LIC005', 2, TRUE,  'Poursuiveur', 4),
('LIC008', 2, TRUE,  'Poursuiveur', 5),
('LIC006', 2, TRUE,  'Batteur',     3),
('LIC011', 2, TRUE,  'Attrapeur',   4),
('LIC001', 2, FALSE, 'Attrapeur',   NULL),
('LIC007', 2, TRUE,  'Batteur',     3);

-- Match 3 : feuille en cours de préparation (non validée, pas d'évaluation)
INSERT INTO Participer VALUES
('LIC002', 3, TRUE,  'Gardien',     NULL),
('LIC003', 3, TRUE,  'Poursuiveur', NULL),
('LIC008', 3, TRUE,  'Poursuiveur', NULL),
('LIC006', 3, TRUE,  'Batteur',     NULL),
('LIC001', 3, TRUE,  'Attrapeur',   NULL);

INSERT INTO Commentaire (numLicence, texte) VALUES
('LIC001', 'Réflexes exceptionnels sur le Vif d''or, très bon capitaine.'),
('LIC002', 'Manque parfois de confiance sous la pluie, mais progresse.'),
('LIC007', 'Coup de Cognard à l''entraînement, repos conseillé.'),
('LIC009', 'Avertissement de l''arbitre après un plaquage tardif.'),
('LIC010', 'Absence signalée pour révisions de BUSE.'),
('LIC013', 'Pas encore intégrée au groupe, excellente analyse tactique.');