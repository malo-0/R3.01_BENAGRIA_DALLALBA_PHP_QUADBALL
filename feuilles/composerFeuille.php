<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/participations.php';

// Véfifier que le numéro du match est dans l'adresse
if (empty($_GET['idRencontre'])) {
    die('Aucun match sélectionné.');
}

$rencontreChoisie = getRencontrePourFeuille($linkpdo, $_GET['idRencontre']);

if (!$rencontreChoisie) {
    die('Ce match n\'existe pas.');
}

// On ne compose que la feuille d'un match à venir
$dateActuelle = date('Y-m-d H:i:s');

if ($rencontreChoisie['dateHeure'] <= $dateActuelle) {
    die('Ce match a déjà eu lieu : sa feuille ne peut plus être modifiée.');
}

$nomAdversaire = htmlspecialchars($rencontreChoisie['nomEquipeAdverse']);
$listeJoueursActifs = getJoueursActifs($linkpdo);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Composer la feuille de match</title>

    <style>
        table, th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <h1>Feuille de match contre <?= $nomAdversaire ?></h1>
    <p>Date : <?= $rencontreChoisie['dateHeure'] ?></p>

    <table>

        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Poste</th>
            <th>Taille (cm)</th>
            <th>Poids (kg)</th>
            <th>Notes</th>
        </tr>

        <?php foreach ($listeJoueursActifs as $joueurActif) { ?>

            <?php
                // Notes déjà obtenues par ce joueur
                $listeNotes = getNotesDuJoueur($linkpdo, $joueurActif['numLicence']);
            ?>

            <tr>
                <td><?= htmlspecialchars($joueurActif['nom']) ?></td>
                <td><?= htmlspecialchars($joueurActif['prenom']) ?></td>
                <td><?= $joueurActif['poste'] ?></td>
                <td><?= $joueurActif['taille'] ?></td>
                <td><?= $joueurActif['poids'] ?></td>
                <td>
                    <?php foreach ($listeNotes as $ligneNote) { ?>
                        <?= $ligneNote['evaluation'] ?>/5
                    <?php } ?>
                </td>
            </tr>

        <?php } ?>

    </table>
</body>
</html>