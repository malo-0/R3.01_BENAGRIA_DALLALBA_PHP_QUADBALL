<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/rencontres.php');

$rencontre = false;
if (!empty($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou pas encore joué : retour à la liste
if (!$rencontre || $rencontre['estPassee'] == 0) {
    header('Location: listeRencontres.php');
    exit;
}

$erreur = '';
$listeResultats = getResultats();

/// Le formulaire a été envoyé
if (isset($_POST['enregistrer'])) {
    $resultat = lireChamp('resultat');

    /// Le résultat doit être une des valeurs autorisées
    if (array_key_exists($resultat, $listeResultats)) {
        modifierResultat($linkpdo, $rencontre['idRencontre'], $resultat);
        header('Location: listeRencontres.php');
        exit;
    }
    $erreur = 'Choisissez un résultat dans la liste.';
}

/// Affichage de la page
$titre = 'Saisir le résultat';
include('../include/header.php');
?>
    <h1>Saisir le résultat</h1>
    <p>
        Match contre <strong><?= htmlspecialchars($rencontre['nomEquipeAdverse']) ?></strong>
        du <?= $rencontre['dateAffichee'] ?>
    </p>

    <?php if (!empty($erreur)) { ?>
        <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
    <?php } ?>

    <form action="saisirResultat.php?id=<?= $rencontre['idRencontre'] ?>" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <p>
            <label for="resultat">Résultat</label>
            <select id="resultat" name="resultat" required>
                <option value="">Choisir</option>
                <?php foreach ($listeResultats as $valeur => $texte) { ?>
                    <option value="<?= $valeur ?>" <?php if ($valeur == $rencontre['resultat']) { echo 'selected'; } ?>><?= $texte ?></option>
                <?php } ?>
            </select>
        </p>
        <p>
            <input type="submit" name="enregistrer" value="Enregistrer">
            <a href="listeRencontres.php">Annuler</a>
        </p>
    </form>
<?php include('../include/footer.php'); ?>
