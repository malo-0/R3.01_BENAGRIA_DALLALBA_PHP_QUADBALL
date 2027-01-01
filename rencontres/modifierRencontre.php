<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/rencontres.php');

/// L'identifiant du match est dans l'adresse : modifierRencontre.php?id=2
$rencontre = false;
if (!empty($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou déjà joué : retour à la liste
if (!$rencontre || $rencontre['estPassee'] == 1) {
    header('Location: listeRencontres.php');
    exit;
}

/// Au premier affichage, le formulaire contient les valeurs de la base
$action = 'modifierRencontre.php?id=' . $rencontre['idRencontre'];
$erreurs = array();
$dateHeure = $rencontre['dateFormulaire'];
$nomEquipeAdverse = $rencontre['nomEquipeAdverse'];
$lieuDeRencontre = $rencontre['lieuDeRencontre'];
$adressePostale = $rencontre['adressePostale'];

/// Le formulaire a été envoyé
if (isset($_POST['enregistrer'])) {
    $dateHeure = lireChamp('dateHeure');
    $nomEquipeAdverse = lireChamp('nomEquipeAdverse');
    $lieuDeRencontre = lireChamp('lieuDeRencontre');
    $adressePostale = lireChamp('adressePostale');

    $erreurs = verifierRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);

    if (empty($erreurs)) {
        try {
            modifierRencontre($linkpdo, $rencontre['idRencontre'], $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);
            header('Location: listeRencontres.php');
            exit;
        } catch (Exception $e) {
            /// La base refuse une date impossible ou un texte trop long
            $erreurs = array('Enregistrement impossible : vérifiez la date et la longueur des textes.');
        }
    }
}

/// Affichage de la page
$titre = 'Modifier un match';
include('../include/header.php');
?>
    <h1>Modifier un match</h1>
    <?php require('../lib/formulaireRencontre.php'); ?>
<?php include('../include/footer.php'); ?>
