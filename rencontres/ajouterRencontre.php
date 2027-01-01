<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/rencontres.php');

/// Au premier affichage, le formulaire est vide
$action = 'ajouterRencontre.php';
$erreurs = array();
$dateHeure = '';
$nomEquipeAdverse = '';
$lieuDeRencontre = 'Domicile';
$adressePostale = '';

/// Le formulaire a été envoyé
if (isset($_POST['enregistrer'])) {
    $dateHeure = lireChamp('dateHeure');
    $nomEquipeAdverse = lireChamp('nomEquipeAdverse');
    $lieuDeRencontre = lireChamp('lieuDeRencontre');
    $adressePostale = lireChamp('adressePostale');

    $erreurs = verifierRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);

    /// Aucune erreur : on enregistre, puis on retourne à la liste
    if (empty($erreurs)) {
        try {
            ajouterRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale);
            header('Location: listeRencontres.php');
            exit;
        } catch (Exception $e) {
            /// La base refuse une date impossible ou un texte trop long
            $erreurs = array('Enregistrement impossible : vérifiez la date et la longueur des textes.');
        }
    }
}

/// Affichage de la page
$titre = 'Ajouter un match';
include('../include/header.php');
?>
    <h1>Ajouter un match</h1>
    <?php require('../lib/formulaireRencontre.php'); ?>
<?php include('../include/footer.php'); ?>
