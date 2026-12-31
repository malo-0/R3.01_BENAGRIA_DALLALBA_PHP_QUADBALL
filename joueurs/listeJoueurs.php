<?php
/// Partir du dossier joueurs pour descendre dans lib (le . colle les deux textes)
/// Pour que le chemin reste juste pour le binôme, où que soit installé le projet

/// Connexion à la base (crée la variable $linkpdo)
require __DIR__ . '/../lib/connexion.php';

/// Fonctions SQL sur les joueurs
require __DIR__ . '/../lib/joueurs.php';

/// Récupérer tous les joueurs dans un tableau
$joueurs = getJoueurs($linkpdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des joueurs</title>
</head>
<body>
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
</body>
</html>