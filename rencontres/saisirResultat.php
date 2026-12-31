<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/rencontres.php';

$rencontre = false;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $rencontre = getRencontre($linkpdo, $_GET['id']);
}

/// Match inexistant ou pas encore joué : retour à la liste
if ($rencontre === false || $rencontre['estPassee'] == 0) {
    header('Location: listeRencontres.php');
    exit;
}

$erreur = '';

/// Le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultat = lireChamp('resultat');

    /// Le résultat doit être une des valeurs autorisées
    if (isset(getResultats()[$resultat])) {
        modifierResultat($linkpdo, $rencontre['idRencontre'], $resultat);
        header('Location: listeRencontres.php');
        exit;
    }
    $erreur = 'Choisissez un résultat dans la liste.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Saisir le résultat</title>
</head>
<body>
    <h1>Saisir le résultat</h1>
    <p>
        Match contre <strong><?= htmlspecialchars($rencontre['nomEquipeAdverse']) ?></strong>
        du <?= date('d/m/Y H:i', strtotime($rencontre['dateHeure'])) ?>
    </p>

    <?php if ($erreur !== '') { ?>
        <p><strong><?= htmlspecialchars($erreur) ?></strong></p>
    <?php } ?>

    <form method="post">
        <p>
            <label for="resultat">Résultat</label>
            <select id="resultat" name="resultat" required>
                <option value="">Choisir</option>
                <?php foreach (getResultats() as $valeur => $texte) { ?>
                    <option value="<?= $valeur ?>" <?php if ($valeur === $rencontre['resultat']) { echo 'selected'; } ?>><?= $texte ?></option>
                <?php } ?>
            </select>
        </p>
        <p>
            <input type="submit" value="Enregistrer">
            <a href="listeRencontres.php">Annuler</a>
        </p>
    </form>
</body>
</html>
