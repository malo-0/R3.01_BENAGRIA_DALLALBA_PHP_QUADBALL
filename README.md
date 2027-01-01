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
4. Vérifier que `extension=pdo_mysql` et `extension=openssl` sont activées dans `php.ini`, puis redémarrer Apache.
5. Bloquer l'accès aux dossiers `sql` et `.git` depuis le navigateur :
   - ajouter à la fin de `C:\Apache24\conf\httpd.conf`, puis redémarrer Apache :
     ```
     <Directory "${SRVROOT}/htdocs/Projet_PHP">
         AllowOverride AuthConfig
     </Directory>
     ```
   - copier `sql/.htaccess` dans le dossier `.git` (Git ne le fait pas tout seul).
6. Ouvrir http://localhost/Projet_PHP/login.php et se connecter avec l'identifiant et le mot de passe écrits dans `lib/identifiants.php`.

## Organisation
- `lib` : library où sont rangées les fonctions qui sont réutilisables
   - `lib/connexion.php` : connexion à la base avec PDO
   - `lib/config.php` : identifiants personnels (ignoré par Git)
   - `lib/config_sans_mdp.php` : modèle pour créer `config.php`
   - `lib/joueurs.php` : fonctions SQL sur les joueurs
   - `lib/rencontres.php` : fonctions SQL sur les matchs
   - `lib/participations.php` : fonctions SQL sur les feuilles de match
   - `lib/formulaireRencontre.php` : formulaire commun à l'ajout et à la modification d'un match
   - `lib/identifiants.php` : identifiant et mot de passe de l'entraîneur, définis à l'avance
   - `lib/verifSession.php` : bloque les pages si l'entraîneur n'est pas connecté, vérifie le jeton CSRF
- `login.php` et `deconnexion.php` : connexion et déconnexion
- `include/` : en-tête, menu et pied de page communs
- `css/style.css` : mise en forme
- `joueurs/` : lister, ajouter, modifier et supprimer les joueurs
- `rencontres/` : lister, ajouter, modifier, supprimer les matchs et saisir les résultats
- `feuilles/` : composer et consulter les feuilles de match
- `sql/bdd.sql` : structure de la base et jeu de données
- `sql/.htaccess` : interdit d'ouvrir le dossier `sql` depuis le navigateur

## Base de données
Tables : `Joueur`, `Rencontre` (le « Match » du MCD, mot réservé), `Participer`, `Commentaire`.

## Use Cases

### Joueurs
- [x] Lister les joueurs
- [x] Ajouter un joueur
- [x] Modifier un joueur (dont son statut)
- [x] Supprimer un joueur (seulement s'il n'a participé à aucun match)

### Matchs
- [x] Lister les matchs
- [x] Ajouter un match
- [x] Modifier un match à venir (pas de date dans le passé)
- [x] Supprimer un match à venir
- [x] Saisir le résultat d'un match joué

### Feuille de match
- [x] Composer la feuille d'un match à venir (joueurs actifs, titulaires, remplaçants, postes)
- [x] Afficher les informations des joueurs (taille, poids, évaluations)
- [x] Consulter une feuille de match
- [x] Modifier la participation d'un joueur
- [x] Retirer un joueur de la feuille
- [x] Vérifier le nombre de joueurs avant validation
- [x] Empêcher la modification après le match

### Évaluations
- [x] Noter les joueurs d'un match joué

### Authentification et interface
- [x] Se connecter (identifiant et mot de passe définis à l'avance)
- [x] Se déconnecter
- [x] Protéger toutes les pages
- [x] Menu de navigation
- [x] Mise en forme CSS
