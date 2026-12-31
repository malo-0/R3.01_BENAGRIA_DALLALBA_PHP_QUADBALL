<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/joueurs.php';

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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer un joueur</title>
</head>
<body>
    <h1>Supprimer un joueur</h1>

    <?php
        if ($suppressionPossible) { ?>

            <p>Voulez-vous vraiment supprimer <?= $nomComplet ?> ?</p>

            <form method="post">
                <input type="submit" name="confirmation" value="Oui, supprimer">
            </form>

    <?php } else { ?>

            <p><?= $nomComplet ?> ne peut pas être supprimé : il figure sur une feuille de match.</p>

    <?php } ?>

    <p><a href="listeJoueurs.php">Retour à la liste</a></p>
</body>
</html>