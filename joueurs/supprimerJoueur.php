<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/joueurs.php');

// Si pas de numéro de licence dans l'adresse alors retour à la liste
if (empty($_GET['numLicence'])) {
    header('Location: listeJoueurs.php');
    exit;
}

// Informations du joueur à supprimer
$joueurASupprimer = getJoueurParLicence($linkpdo, $_GET['numLicence']);

// Si num de licence inconnu alors retour à la liste
if (!$joueurASupprimer) {
    header('Location: listeJoueurs.php');
    exit;
}

$licenceASupprimer = $joueurASupprimer['numLicence'];
$nomComplet = htmlspecialchars($joueurASupprimer['prenom'] . ' ' . $joueurASupprimer['nom']);

// On peut supprimer le joueur uniquement s'il n'est sur aucune feuille de match
$nombreDeMatchs = compterMatchsDuJoueur($linkpdo, $licenceASupprimer);
$suppressionPossible = ($nombreDeMatchs == 0);

// L'entraîneur a cliqué sur le bouton de confirmation
if (!empty($_POST['confirmation']) && $suppressionPossible) {
    supprimerJoueur($linkpdo, $licenceASupprimer);
    header('Location: listeJoueurs.php');
    exit;
}

/// Affichage de la page
$titre = 'Supprimer un joueur';
include('../include/header.php');
?>
    <h1>Supprimer un joueur</h1>

    <?php
        if ($suppressionPossible) { ?>

            <p>Voulez-vous vraiment supprimer <?= $nomComplet ?> ?</p>

            <form action="supprimerJoueur.php?numLicence=<?= htmlspecialchars($licenceASupprimer) ?>" method="post">
                <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                <input type="submit" name="confirmation" value="Oui, supprimer">
            </form>

    <?php } else { ?>

            <p><?= $nomComplet ?> ne peut pas être supprimé : il figure sur une feuille de match.</p>

    <?php } ?>

    <p><a href="listeJoueurs.php">Retour à la liste</a></p>
<?php include('../include/footer.php'); ?>
