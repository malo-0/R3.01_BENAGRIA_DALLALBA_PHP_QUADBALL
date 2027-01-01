<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/joueurs.php');

// Pas de numéro de licence dans l'adresse : retour à la liste
if (empty($_GET['numLicence'])) {
    header('Location: listeJoueurs.php');
    exit;
}

// Informations actuelles du joueur, lues dans la base
$joueurAModifier = getJoueurParLicence($linkpdo, $_GET['numLicence']);

// Numéro de licence inconnu : retour à la liste
if (!$joueurAModifier) {
    header('Location: listeJoueurs.php');
    exit;
}

$messageErreur = '';

// Le formulaire a été envoyé
if (!empty($_POST)) {

    // Tous les champs doivent être remplis
    if (empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['poste'])
        || empty($_POST['statut']) || empty($_POST['dateNaissance'])
        || empty($_POST['taille']) || empty($_POST['poids'])) {
        $messageErreur = 'Tous les champs sont obligatoires.';

    // La date de naissance ne peut pas être dans le futur
    } elseif ($_POST['dateNaissance'] > date('Y-m-d')) {
        $messageErreur = 'La date de naissance est dans le futur.';

    } else {
        // Nouvelles valeurs à enregistrer
        $nouvellesInfos = array(
            'numLicence'    => $joueurAModifier['numLicence'],
            'nom'           => $_POST['nom'],
            'prenom'        => $_POST['prenom'],
            'poste'         => $_POST['poste'],
            'statut'        => $_POST['statut'],
            'dateNaissance' => $_POST['dateNaissance'],
            'taille'        => $_POST['taille'],
            'poids'         => $_POST['poids']
        );

        try {
            modifierJoueur($linkpdo, $nouvellesInfos);
            header('Location: listeJoueurs.php');
            exit;
        } catch (Exception $e) {
            $messageErreur = 'Modification impossible, vérifiez les valeurs saisies.';
        }
    }
}

// Valeurs actuelles du joueur
$posteActuel = $joueurAModifier['poste'];
$statutActuel = $joueurAModifier['statut'];

// Tout ce qu'on peut choisir dans les listes déroulantes
$listePostes = array('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur');
$listeStatuts = array('Actif', 'Blesse', 'Suspendu', 'Absent');

/// Affichage de la page
$titre = 'Modifier un joueur';
include('../include/header.php');
?>
    <h1>Modifier un joueur</h1>
    <p>Licence : <?= htmlspecialchars($joueurAModifier['numLicence']) ?></p>
    <?php if (!empty($messageErreur)) { ?>
        <p class="erreur"><?= $messageErreur ?></p>
    <?php } ?>

    <form action="modifierJoueur.php?numLicence=<?= htmlspecialchars($joueurAModifier['numLicence']) ?>" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <p>Nom : <input type="text" name="nom" maxlength="50" required
            value="<?= htmlspecialchars($joueurAModifier['nom']) ?>"></p>
        <p>Prénom : <input type="text" name="prenom" maxlength="50" required
            value="<?= htmlspecialchars($joueurAModifier['prenom']) ?>"></p>

        <p>Poste :
            <select name="poste">
                <?php foreach ($listePostes as $choixPoste) { ?>
                    <option value="<?= $choixPoste ?>"
                        <?php
                            if ($choixPoste == $posteActuel) {
                                echo 'selected';
                            }
                        ?>>
                        <?= $choixPoste ?>
                    </option>
                <?php } ?>
            </select>
        </p>

        <p>Statut :
            <select name="statut">
                <?php foreach ($listeStatuts as $choixStatut) { ?>
                    <option value="<?= $choixStatut ?>"
                        <?php
                            if ($choixStatut == $statutActuel) {
                                echo 'selected';
                            }
                        ?>>
                        <?= $choixStatut ?>
                    </option>
                <?php } ?>
            </select>
        </p>

        <p>Date de naissance : <input type="date" name="dateNaissance" required
            value="<?= $joueurAModifier['dateNaissance'] ?>"></p>
        <p>Taille (cm) : <input type="number" name="taille" min="100" max="250" required
            value="<?= $joueurAModifier['taille'] ?>"></p>
        <p>Poids (kg) : <input type="number" name="poids" min="30" max="200" required
            value="<?= $joueurAModifier['poids'] ?>"></p>
        <input type="submit" value="Enregistrer">
    </form>

    <p><a href="listeJoueurs.php">Retour à la liste</a></p>
<?php include('../include/footer.php'); ?>
