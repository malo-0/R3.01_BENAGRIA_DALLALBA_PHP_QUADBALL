DROP DATABASE IF EXISTS PROJET_PHP;
CREATE DATABASE PROJET_PHP CHARACTER SET utf8mb4;
USE PROJET_PHP;

CREATE TABLE JOUEUR (
    numLicence    VARCHAR(20) PRIMARY KEY,
    nom           VARCHAR(50) NOT NULL,
    prenom        VARCHAR(50) NOT NULL,
    poste         ENUM('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur') NOT NULL,
    statut        ENUM('Actif', 'Blesse', 'Suspendu', 'Absent') NOT NULL DEFAULT 'Actif',
    dateNaissance DATE NOT NULL,
    taille        INT NOT NULL,   -- en cm
    poids         INT NOT NULL    -- en kg
);

CREATE TABLE RENCONTRE (
    idRencontre      INT AUTO_INCREMENT PRIMARY KEY,
    dateHeure        DATETIME NOT NULL,
    nomEquipeAdverse VARCHAR(100) NOT NULL,
    lieuDeRencontre  ENUM('Domicile', 'Exterieur') NOT NULL,
    adressePostale   VARCHAR(255) NOT NULL,
    resultat         ENUM('Victoire', 'Defaite', 'Nul'),   -- vide tant que non joué
    feuilleDeMatch   BOOLEAN NOT NULL DEFAULT FALSE        -- feuille validée ?
);

CREATE TABLE COMMENTAIRE (
    idCommentaire   INT AUTO_INCREMENT,
    numLicence      VARCHAR(20) NOT NULL,
    dateCommentaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    texte           TEXT NOT NULL,
    PRIMARY KEY (idCommentaire, numLicence),
    FOREIGN KEY (numLicence) REFERENCES Joueur(numLicence) ON DELETE CASCADE
);

CREATE TABLE PARTICIPER (
    numLicence  VARCHAR(20),
    idRencontre INT,
    titulaire   BOOLEAN NOT NULL,
    posteOccupe ENUM('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur') NOT NULL,
    evaluation  INT CHECK (evaluation BETWEEN 1 AND 5),    -- vide avant le match
    PRIMARY KEY (numLicence, idRencontre),
    FOREIGN KEY (numLicence) REFERENCES Joueur(numLicence),
    FOREIGN KEY (idRencontre) REFERENCES Rencontre(idRencontre)
);

INSERT INTO Joueur VALUES
('LIC001','Dupont','Léa','Poursuiveur','Actif','2005-03-14',168,60),
('LIC002','Martin','Hugo','Gardien','Actif','2004-07-02',185,80),
('LIC003','Bernard','Inès','Poursuiveur','Actif','2006-01-21',172,63),
('LIC004','Petit','Noah','Poursuiveur','Actif','2005-11-09',178,72),
('LIC005','Robert','Chloé','Batteur','Actif','2004-05-30',165,58),
('LIC006','Richard','Adam','Batteur','Actif','2003-09-17',182,77),
('LIC007','Durand','Zoé','Attrapeur','Actif','2006-04-05',160,52),
('LIC008','Leroy','Tom','Poursuiveur','Actif','2005-08-26',175,70),
('LIC009','Moreau','Jade','Batteur','Blessé','2004-12-12',170,64),
('LIC010','Simon','Lucas','Gardien','Suspendu','2003-02-19',188,85),
('LIC011','Laurent','Emma','Attrapeur','Absent','2005-06-08',163,55);

-- un match joué et un match à venir
INSERT INTO Rencontre VALUES
(1,'2026-12-12 14:00','Toulouse Quidditch','Domicile','1 rue du Stade, 31000 Toulouse','Victoire',TRUE),
(2,'2027-01-16 15:00','Caracals Lyon Quadball','Exterieur','8 avenue des Sports, 33000 Bordeaux',NULL,FALSE);

-- feuille du match joué : 7 titulaires et 1 remplaçant
INSERT INTO Participer VALUES
('LIC001',1,TRUE,'Poursuiveur',4),
('LIC002',1,TRUE,'Gardien',5),
('LIC003',1,TRUE,'Poursuiveur',3),
('LIC004',1,TRUE,'Poursuiveur',4),
('LIC005',1,TRUE,'Batteur',3),
('LIC006',1,TRUE,'Batteur',4),
('LIC007',1,TRUE,'Attrapeur',5),
('LIC008',1,FALSE,'Poursuiveur',2);

INSERT INTO Commentaire (numLicence, texte) VALUES
('LIC001','Très bonne vision du jeu.'),
('LIC009','Entorse à la cheville, à revoir dans un mois.');