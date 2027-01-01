<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

// Connexion à la base et fonctions sur les joueurs
require('../lib/connexion.php');
require('../lib/joueurs.php');

// Message d'erreur, vide au départ
$erreur = '';

// $_POST n'est pas vide seulement si le formulaire a été envoyé
if (!empty($_POST)) {

    // On vérifie que tous les champs obligatoires sont remplis
    if (!empty($_POST['numLicence']) && !empty($_POST['nom']) && !empty($_POST['prenom'])
        && !empty($_POST['poste']) && !empty($_POST['statut']) && !empty($_POST['dateNaissance'])
        && !empty($_POST['taille']) && !empty($_POST['poids'])) {

        // La date de naissance ne peut pas être dans le futur
        if ($_POST['dateNaissance'] > date('Y-m-d')) {
            $erreur = 'La date de naissance est dans le futur.';
        } else {
            // Tableau associatif : une clé par marqueur de la requête
            $joueur = array(
                'numLicence'    => $_POST['numLicence'],
                'nom'           => $_POST['nom'],
                'prenom'        => $_POST['prenom'],
                'poste'         => $_POST['poste'],
                'statut'        => $_POST['statut'],
                'dateNaissance' => $_POST['dateNaissance'],
                'taille'        => $_POST['taille'],
                'poids'         => $_POST['poids']
            );

            try {
                ajouterJoueurs($linkpdo, $joueur);
                // Redirection vers la liste, puis arrêt du script
                header('Location: listeJoueurs.php');
                exit;
            } catch (Exception $e) {
                $erreur = 'Ajout impossible (ce numéro de licence existe peut-être déjà).';
            }
        }
    } else {
        $erreur = 'Tous les champs sont obligatoires.';
    }
}

/// Affichage de la page
$titre = 'Ajouter un joueur';
include('../include/header.php');
?>
    <h1>Ajouter un joueur</h1>
    <?php if (!empty($erreur)) { ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php } ?>

    <?php // Le formulaire est envoyé à cette même page ?>
    <form action="ajouterJoueur.php" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <p>Licence : <input type="text" name="numLicence" maxlength="20" required></p>
        <p>Nom : <input type="text" name="nom" maxlength="50" required></p>
        <p>Prénom : <input type="text" name="prenom" maxlength="50" required></p>
        <p>Poste :
            <select name="poste">
                <option>Gardien</option>
                <option>Poursuiveur</option>
                <option>Batteur</option>
                <option>Attrapeur</option>
            </select>
        </p>
        <p>Statut :
            <select name="statut">
                <option>Actif</option>
                <option>Blesse</option>
                <option>Suspendu</option>
                <option>Absent</option>
            </select>
        </p>
        <p>Date de naissance : <input type="date" name="dateNaissance" required></p>
        <p>Taille (cm) : <input type="number" name="taille" min="100" max="250" required></p>
        <p>Poids (kg) : <input type="number" name="poids" min="30" max="200" required></p>
        <input type="submit" value="Ajouter">
    </form>

    <p><a href="listeJoueurs.php">Retour à la liste</a></p>
<?php include('../include/footer.php'); ?>
