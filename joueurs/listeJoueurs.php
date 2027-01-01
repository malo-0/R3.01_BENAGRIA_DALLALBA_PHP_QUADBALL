<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

/// Les chemins partent du dossier joueurs : ../ remonte à la racine du projet

/// Connexion à la base (crée la variable $linkpdo)
require('../lib/connexion.php');

/// Fonctions SQL sur les joueurs
require('../lib/joueurs.php');

/// Récupérer tous les joueurs dans un tableau
$joueurs = getJoueurs($linkpdo);

/// Affichage de la page
$titre = 'Liste des joueurs';
include('../include/header.php');
?>
    <h1>Liste des joueurs</h1>
    <p><a href="ajouterJoueur.php">Ajouter un joueur</a></p>

        <table>

            <?php // Ligne d'en-tête : les titres des colonnes ?>
            <tr>
                <th>Licence</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Poste</th>
                <th>Statut</th>
                <th>Naissance</th>
                <th>Taille (cm)</th>
                <th>Poids (kg)</th>
                <th>Actions</th>
            </tr>

            <?php // Une ligne par joueur : $data contient le joueur en cours ?>
            <?php foreach ($joueurs as $data) { ?>

            <tr>
                <?php // htmlspecialchars : affiche le texte saisi sans l'interpréter comme du HTML ?>
                <td><?= htmlspecialchars($data['numLicence']) ?></td>
                <td><?= htmlspecialchars($data['nom']) ?></td>
                <td><?= htmlspecialchars($data['prenom']) ?></td>
                <td><?= $data['poste'] ?></td>
                <td><?= $data['statut'] ?></td>
                <td><?= $data['dateNaissance'] ?></td>
                <td><?= $data['taille'] ?></td>
                <td><?= $data['poids'] ?></td>
                <td>
                    <?php
                    // Num de licence du joueur de cette ligne
                    $licenceDuJoueur = htmlspecialchars($data['numLicence']);
                    ?>

                    <a href="modifierJoueur.php?numLicence=<?= $licenceDuJoueur ?>">Modifier</a>
                    <a href="supprimerJoueur.php?numLicence=<?= $licenceDuJoueur ?>">Supprimer</a>
                </td>
            </tr>

            <?php } // fin de la boucle ?>

        </table>
<?php include('../include/footer.php'); ?>
