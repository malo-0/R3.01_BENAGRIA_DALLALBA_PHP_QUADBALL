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

// On ne note que les joueurs d'un match passé
if ($rencontreChoisie['dateHeure'] > date('Y-m-d H:i:s')) {
    die('Ce match n\'a pas encore eu lieu.');
}

$idRencontre = $rencontreChoisie['idRencontre'];
$nomAdversaire = htmlspecialchars($rencontreChoisie['nomEquipeAdverse']);
$listeParticipants = getDetailFeuille($linkpdo, $idRencontre);
$listeNotesPossibles = array(1, 2, 3, 4, 5);

// Le formulaire a été envoyé
if (!empty($_POST)) {

    foreach ($listeParticipants as $participant) {

        $licence = $participant['numLicence'];

        // On enregistre seulement une note comprise entre 1 et 5
        if (!empty($_POST['note'][$licence])
            && in_array($_POST['note'][$licence], $listeNotesPossibles)) {

            enregistrerNote($linkpdo, $idRencontre, $licence, $_POST['note'][$licence]);
        }
    }
    header('Location: consulterFeuille.php?idRencontre=' . $idRencontre);
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Noter les joueurs</title>
</head>
<body>
    <h1>Noter les joueurs du match contre <?= $nomAdversaire ?></h1>

    <form method="post">

        <?php foreach ($listeParticipants as $participant) { ?>

            <?php
                $licence = htmlspecialchars($participant['numLicence']);
                $nomComplet = htmlspecialchars($participant['prenom'] . ' ' . $participant['nom']);
                $noteActuelle = $participant['evaluation'];
            ?>

            <p>
                <?= $nomComplet ?> (<?= $participant['posteOccupe'] ?>) :

                <select name="note[<?= $licence ?>]">
                    <option value="">Pas de note</option>

                    <?php foreach ($listeNotesPossibles as $choixNote) { ?>

                        <option value="<?= $choixNote ?>"
                            <?php
                                if ($choixNote == $noteActuelle) {
                                    echo 'selected';
                                }
                            ?>>
                            <?= $choixNote ?>
                        </option>

                    <?php } ?>

                </select>
            </p>

        <?php } ?>

        <input type="submit" value="Enregistrer les notes">
    </form>

    <p><a href="consulterFeuille.php?idRencontre=<?= $idRencontre ?>">Retour à la feuille</a></p>
</body>
</html>