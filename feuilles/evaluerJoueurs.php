<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/participations.php');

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

/// Affichage de la page
$titre = 'Noter les joueurs';
include('../include/header.php');
?>
    <h1>Noter les joueurs du match contre <?= $nomAdversaire ?></h1>

    <form action="evaluerJoueurs.php?idRencontre=<?= $idRencontre ?>" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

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
<?php include('../include/footer.php'); ?>
