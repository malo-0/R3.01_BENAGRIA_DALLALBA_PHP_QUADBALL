<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/participations.php';

// Le numéro du match doit être dans l'adresse
if (empty($_GET['idRencontre'])) {
    die('Aucun match sélectionné.');
}

$rencontreChoisie = getRencontrePourFeuille($linkpdo, $_GET['idRencontre']);

if (!$rencontreChoisie) {
    die('Ce match n\'existe pas.');
}

$idRencontre = $rencontreChoisie['idRencontre'];
$nomAdversaire = htmlspecialchars($rencontreChoisie['nomEquipeAdverse']);
$listeParticipants = getDetailFeuille($linkpdo, $idRencontre);

// La feuille n'est modifiable que si le match n'a pas encore eu lieu
$matchAVenir = ($rencontreChoisie['dateHeure'] > date('Y-m-d H:i:s'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Feuille de match</title>

    <style>
        table, th, td {
            border: 1px solid black;
        }
    </style>
</head>
<body>
    <h1>Feuille de match contre <?= $nomAdversaire ?></h1>
    <p>Date : <?= $rencontreChoisie['dateHeure'] ?></p>

    <?php
        if (empty($listeParticipants)) { ?>
            <p>Aucun joueur n'est inscrit pour ce match.</p>
    <?php } else { ?>
        <table>

            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Rôle</th>
                <th>Poste</th>
                <th>Note</th>
            </tr>

            <?php foreach ($listeParticipants as $participant) { ?>

                <?php
                    $role = 'Remplacant';

                    if ($participant['titulaire'] == 1) {
                        $role = 'Titulaire';
                    }

                    $noteAffichee = 'Pas encore noté';

                    if (!empty($participant['evaluation'])) {
                        $noteAffichee = $participant['evaluation'] . '/5';
                    }
                ?>

                <tr>
                    <td><?= htmlspecialchars($participant['nom']) ?></td>
                    <td><?= htmlspecialchars($participant['prenom']) ?></td>
                    <td><?= $role ?></td>
                    <td><?= $participant['posteOccupe'] ?></td>
                    <td><?= $noteAffichee ?></td>
                </tr>

            <?php } ?>

        </table>

    <?php } ?>

    <?php if ($matchAVenir) { ?>
        <p>
            <a href="composerFeuille.php?idRencontre=<?= $idRencontre ?>">
                Modifier la feuille
            </a>
        </p>
    <?php } ?>

    <?php
        if (!$matchAVenir && !empty($listeParticipants)) { ?>
            <p>
                <a href="evaluerJoueurs.php?idRencontre=<?= $idRencontre ?>">
                    Noter les joueurs
                </a>
            </p>
    <?php } ?>

</body>
</html>