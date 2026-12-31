# R3.01_BENAGRIA_DALLALBA_PHP_QUADBALL

Application web permettant à l'entraîneur de gérer ses joueurs et ses matchs.
PHP (procédural), MySQL, PDO, Apache.

Sport : le QUADBALL (Quidditch)

## MCD
Création du MCD, validé par Monsieur PIQUE

## Installation
1. Cloner le projet dans `C:\Apache24\htdocs\Projet_PHP`.
2. Exécuter `sql/bdd.sql` dans Beekeeper (crée la base `Projet_PHP` et ses données de test).
   Attention : cela efface la base `Projet_PHP` existante.
3. Copier `lib/config_sans_mdp.php` en `lib/config.php` et y mettre son mot de passe MySQL.
4. Vérifier que `extension=pdo_mysql` est activée dans `php.ini`.
5. Ouvrir http://localhost/Projet_PHP/joueurs/listeJoueurs.php

## Organisation
- `lib` : library où sont rangées les fonctions qui sont réutilisables
  - `lib/connexion.php` : connexion à la base avec PDO
  - `lib/config.php` : identifiants personnels (ignoré par Git)
  - `lib/joueurs.php` : fonctions SQL sur les joueurs
- `joueurs/` : pages affichées à l'utilisateur
- `sql/bdd.sql` : structure de la base et jeu de données

## Base de données
Tables : `Joueur`, `Rencontre` (le « Match » du MCD, mot réservé), `Participer`, `Commentaire`.

## Avancement
- [x] Base de données et jeu de données
- [x] Lister les joueurs
- [ ] Ajouter un joueur (à tester)
- [ ] Modifier et supprimer un joueur
- [ ] Gestion des matchs
- [ ] Feuilles de match et évaluations
- [ ] Authentification, menu et mise en forme
