<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/rencontres.php';

/// L'identifiant du match est dans l'adresse : modifierRencontre.php?id=2
$rencontre = false;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou déjà joué : retour à la liste
if ($rencontre === false || $rencontre['estPassee'] == 1) {
    header('Location: listeRencontres.php');
    exit;
}

/// Au premier affichage, le formulaire contient les valeurs de la base
$erreurs = array();
$dateHeure = date('Y-m-d\TH:i', strtotime($rencontre['dateHeure']));
$nomEquipeAdverse = $rencontre['nomEquipeAdverse'];
$lieuDeRencontre = $rencontre['lieuDeRencontre'];
$adressePostale = $rencontre['adressePostale'];

/// Le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dateHeure = lireChamp('dateHeure');
    $nomEquipeAdverse = lireChamp('nomEquipeAdverse');
    $lieuDeRencontre = lireChamp('lieuDeRencontre');
    $adressePostale = lireChamp('adressePostale');

    $erreurs = verifierRencontre($dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);

    if (count($erreurs) === 0) {
        modifierRencontre($linkpdo, $rencontre['idRencontre'], $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);
        header('Location: listeRencontres.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un match</title>
</head>
<body>
    <h1>Modifier un match</h1>
    <?php require __DIR__ . '/../lib/formulaireRencontre.php'; ?>
</body>
</html>
