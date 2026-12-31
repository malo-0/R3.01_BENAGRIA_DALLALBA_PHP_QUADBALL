<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/rencontres.php';

$rencontre = false;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou déjà joué : retour à la liste
if ($rencontre === false || $rencontre['estPassee'] == 1) {
    header('Location: listeRencontres.php');
    exit;
}

/// Ouvrir la page ne supprime rien : il faut envoyer le formulaire de confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    supprimerRencontre($linkpdo, $rencontre['idRencontre']);
    header('Location: listeRencontres.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer un match</title>
</head>
<body>
    <h1>Supprimer un match</h1>
    <p>
        Voulez-vous vraiment supprimer le match contre
        <strong><?= htmlspecialchars($rencontre['nomEquipeAdverse']) ?></strong>
        du <?= date('d/m/Y H:i', strtotime($rencontre['dateHeure'])) ?> ?
    </p>
    <p>Sa feuille de match sera supprimée aussi.</p>

    <form method="post">
        <input type="submit" value="Supprimer">
        <a href="listeRencontres.php">Annuler</a>
    </form>
</body>
</html>
