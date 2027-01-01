<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/rencontres.php');

$rencontre = false;
if (!empty($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou déjà joué : retour à la liste
if (!$rencontre || $rencontre['estPassee'] == 1) {
    header('Location: listeRencontres.php');
    exit;
}

/// Ouvrir la page ne supprime rien : il faut envoyer le formulaire de confirmation
if (isset($_POST['supprimer'])) {
    supprimerRencontre($linkpdo, $rencontre['idRencontre']);
    header('Location: listeRencontres.php');
    exit;
}

/// Affichage de la page
$titre = 'Supprimer un match';
include('../include/header.php');
?>
    <h1>Supprimer un match</h1>
    <p>
        Voulez-vous vraiment supprimer le match contre
        <strong><?= htmlspecialchars($rencontre['nomEquipeAdverse']) ?></strong>
        du <?= $rencontre['dateAffichee'] ?> ?
    </p>
    <p>Sa feuille de match sera supprimée aussi.</p>

    <form action="supprimerRencontre.php?id=<?= $rencontre['idRencontre'] ?>" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input type="submit" name="supprimer" value="Supprimer">
        <a href="listeRencontres.php">Annuler</a>
    </form>
<?php include('../include/footer.php'); ?>
