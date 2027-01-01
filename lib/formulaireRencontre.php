<?php
/// Formulaire commun à ajouterRencontre.php et modifierRencontre.php
/// La page qui l'inclut doit avoir créé : $action, $erreurs, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale
?>
<?php foreach ($erreurs as $erreur) { ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php } ?>

<?php // $action est l'adresse de la page qui reçoit le formulaire ?>
<form action="<?= $action ?>" method="post">
    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
    <p>
        <label for="dateHeure">Date et heure</label>
        <input type="datetime-local" id="dateHeure" name="dateHeure" value="<?= htmlspecialchars($dateHeure) ?>" required>
    </p>
    <p>
        <label for="nomEquipeAdverse">Équipe adverse</label>
        <input type="text" id="nomEquipeAdverse" name="nomEquipeAdverse" maxlength="100" value="<?= htmlspecialchars($nomEquipeAdverse) ?>" required>
    </p>
    <p>
        <label for="lieuDeRencontre">Lieu</label>
        <select id="lieuDeRencontre" name="lieuDeRencontre">
            <?php foreach (getLieux() as $valeur => $texte) { ?>
                <option value="<?= $valeur ?>" <?php if ($valeur == $lieuDeRencontre) { echo 'selected'; } ?>><?= $texte ?></option>
            <?php } ?>
        </select>
    </p>
    <p>
        <label for="adressePostale">Adresse</label>
        <input type="text" id="adressePostale" name="adressePostale" maxlength="255" value="<?= htmlspecialchars($adressePostale) ?>" required>
    </p>
    <p>
        <input type="submit" name="enregistrer" value="Enregistrer">
        <a href="listeRencontres.php">Annuler</a>
    </p>
</form>
