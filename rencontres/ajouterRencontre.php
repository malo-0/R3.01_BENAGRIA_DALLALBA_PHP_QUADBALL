<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/rencontres.php';

/// Au premier affichage, le formulaire est vide
$erreurs = array();
$dateHeure = '';
$nomEquipeAdverse = '';
$lieuDeRencontre = 'Domicile';
$adressePostale = '';

/// Le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dateHeure = lireChamp('dateHeure');
    $nomEquipeAdverse = lireChamp('nomEquipeAdverse');
    $lieuDeRencontre = lireChamp('lieuDeRencontre');
    $adressePostale = lireChamp('adressePostale');

    $erreurs = verifierRencontre($dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);

    /// Aucune erreur : on enregistre, puis on retourne à la liste
    if (count($erreurs) === 0) {
        ajouterRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);
        header('Location: listeRencontres.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un match</title>
</head>
<body>
    <h1>Ajouter un match</h1>
    <?php require __DIR__ . '/../lib/formulaireRencontre.php'; ?>
</body>
</html>
