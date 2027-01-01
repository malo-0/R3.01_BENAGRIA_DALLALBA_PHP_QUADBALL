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

// Choix proposés dans les listes déroulantes
$listeRoles = array('Titulaire', 'Remplacant');
$listePostes = array('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur');

// Noms des joueurs choisis, pour le récapitulatif
$listeTitulaires = array();
$listeRemplacants = array();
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

    <form method="post">

    <table>

        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Poste</th>
            <th>Taille (cm)</th>
            <th>Poids (kg)</th>
            <th>Notes</th>
            <th>Sélection</th>
            <th>Poste au match</th>
        </tr>

        <?php foreach ($listeJoueursActifs as $joueurActif) { ?>

            <?php
                $licence = $joueurActif['numLicence'];
                $nomComplet = htmlspecialchars($joueurActif['prenom'] . ' ' . $joueurActif['nom']);

                // Notes déjà obtenues par ce joueur
                $listeNotes = getNotesDuJoueur($linkpdo, $licence);

                // Par défaut : non sélectionné, à son poste habituel
                $roleChoisi = '';
                $posteChoisi = $joueurActif['poste'];

                // Si le formulaire a été envoyé, on garde les choix faits
                if (!empty($_POST['role'][$licence])) {
                    $roleChoisi = $_POST['role'][$licence];
                }

                if (!empty($_POST['posteMatch'][$licence])
                    && in_array($_POST['posteMatch'][$licence], $listePostes)) {
                    $posteChoisi = $_POST['posteMatch'][$licence];
                }

                // On range le joueur dans le récapitulatif
                if ($roleChoisi == 'Titulaire') {
                    $listeTitulaires[] = $nomComplet . ' (' . $posteChoisi . ')';
                } elseif ($roleChoisi == 'Remplacant') {
                    $listeRemplacants[] = $nomComplet . ' (' . $posteChoisi . ')';
                }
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
                <td>
                    <select name="role[<?= htmlspecialchars($licence) ?>]">
                        <option value="">Non sélectionné</option>

                        <?php foreach ($listeRoles as $choixRole) { ?>

                            <option value="<?= $choixRole ?>"
                                <?php
                                    if ($choixRole == $roleChoisi) {
                                        echo 'selected';
                                    }
                                ?>>
                                <?= $choixRole ?>
                            </option>

                        <?php } ?>

                    </select>
                </td>

                <td>
                    <select name="posteMatch[<?= htmlspecialchars($licence) ?>]">

                        <?php foreach ($listePostes as $choixPoste) { ?>

                            <option value="<?= $choixPoste ?>"
                                <?php
                                    if ($choixPoste == $posteChoisi) {
                                        echo 'selected';
                                    }
                                ?>>
                                <?= $choixPoste ?>
                            </option>

                        <?php } ?>

                    </select>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><input type="submit" value="Voir ma sélection"></p>

    </form>

    <?php if (!empty($_POST)) { ?>

        <h2>Titulaires : <?= count($listeTitulaires) ?></h2>

        <?php foreach ($listeTitulaires as $ligneTitulaire) { ?>
            <p><?= $ligneTitulaire ?></p>
        <?php } ?>

        <h2>Remplaçants : <?= count($listeRemplacants) ?></h2>

        <?php foreach ($listeRemplacants as $ligneRemplacant) { ?>
            <p><?= $ligneRemplacant ?></p>
        <?php } ?>

    <?php } ?>
</body>
</html>