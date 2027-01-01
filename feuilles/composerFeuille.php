<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

require('../lib/connexion.php');
require('../lib/participations.php');

// Véfifier que le numéro du match est dans l'adresse
if (empty($_GET['idRencontre'])) {
    die('Aucun match sélectionné.');
}

$rencontreChoisie = getRencontrePourFeuille($linkpdo, $_GET['idRencontre']);

if (!$rencontreChoisie) {
    die('Ce match n\'existe pas.');
}

// On ne compose que la feuille d'un match à venir
$dateActuelle = date('Y-m-d H:i:s');

if ($rencontreChoisie['dateHeure'] <= $dateActuelle) {
    die('Ce match a déjà eu lieu : sa feuille ne peut plus être modifiée.');
}

$idRencontre = $rencontreChoisie['idRencontre'];
$nomAdversaire = htmlspecialchars($rencontreChoisie['nomEquipeAdverse']);
$listeJoueursActifs = getJoueursActifs($linkpdo);

// Choix proposés dans les listes déroulantes
$listeRoles = array('Titulaire', 'Remplacant');
$listePostes = array('Gardien', 'Poursuiveur', 'Batteur', 'Attrapeur');

// Noms des joueurs choisis, pour le récapitulatif
$listeTitulaires = array();
$listeRemplacants = array();

// Joueurs choisis : leur rôle et leur poste, rangés par numéro de licence
$listeChoix = array();
$listeErreurs = array();

if (empty($_POST)) {

    // Première visite : on reprend la feuille déjà enregistrée
    foreach (getFeuilleEnregistree($linkpdo, $idRencontre) as $participation) {

        $role = 'Remplacant';

        if ($participation['titulaire'] == 1) {
            $role = 'Titulaire';
        }

        $listeChoix[$participation['numLicence']] = array(
            'role'  => $role,
            'poste' => $participation['posteOccupe']
        );
    }

} else {

    // Formulaire envoyé : on lit les choix des joueurs actifs uniquement
    foreach ($listeJoueursActifs as $joueurActif) {

        $licence = $joueurActif['numLicence'];

        if (!empty($_POST['role'][$licence])
            && !empty($_POST['posteMatch'][$licence])
            && in_array($_POST['role'][$licence], $listeRoles)
            && in_array($_POST['posteMatch'][$licence], $listePostes)) {

            $listeChoix[$licence] = array(
                'role'  => $_POST['role'][$licence],
                'poste' => $_POST['posteMatch'][$licence]
            );
        }
    }

    // Nombre de titulaires exigé à chaque poste
    $nombreExige = array('Gardien' => 1, 'Poursuiveur' => 3, 'Batteur' => 2, 'Attrapeur' => 1);

    // Nombre de titulaires choisis à chaque poste
    $nombreChoisi = array('Gardien' => 0, 'Poursuiveur' => 0, 'Batteur' => 0, 'Attrapeur' => 0);

    foreach ($listeChoix as $choix) {

        if ($choix['role'] == 'Titulaire') {
            $poste = $choix['poste'];
            $nombreChoisi[$poste] = $nombreChoisi[$poste] + 1;
        }
    }

    // On compare, poste par poste
    $i = 0;

    foreach ($nombreExige as $poste => $nombre) {

        if ($nombreChoisi[$poste] != $nombre) {
            $listeErreurs[$i] = $poste . ' : ' . $nombreChoisi[$poste]
                . ' titulaire(s) choisi(s), il en faut ' . $nombre . '.';
            $i++;
        }
    }

    // Nombre total de joueurs choisis
    $nombreJoueurs = 0;

    foreach ($listeChoix as $choix) {
        $nombreJoueurs++;
    }

    if ($nombreJoueurs > 21) {
        $listeErreurs[$i] = 'Une feuille de match contient 21 joueurs au maximum.';
    }

    // Aucune erreur : on enregistre, puis on recharge la page
    if (empty($listeErreurs)) {
        enregistrerFeuille($linkpdo, $idRencontre, $listeChoix);

        header('Location: composerFeuille.php?idRencontre=' . $idRencontre . '&enregistre=oui');
        exit;
    }
}

/// Affichage de la page
$titre = 'Composer la feuille de match';
include('../include/header.php');
?>
    <h1>Feuille de match contre <?= $nomAdversaire ?></h1>
    <p>Date : <?= $rencontreChoisie['dateHeure'] ?></p>

    <?php
        if (!empty($_GET['enregistre'])) { ?>
            <p class="succes">La feuille de match est enregistrée.</p>
        <?php } ?>

        <?php
        foreach ($listeErreurs as $messageErreur) { ?>
            <p class="erreur"><?= $messageErreur ?></p>
        <?php } ?>

    <form action="composerFeuille.php?idRencontre=<?= $idRencontre ?>" method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

    <table>

        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Poste</th>
            <th>Taille (cm)</th>
            <th>Poids (kg)</th>
            <th>Notes</th>
            <th>Sélection</th>
            <th>Poste au match</th>
        </tr>

        <?php foreach ($listeJoueursActifs as $joueurActif) { ?>

            <?php
                $licence = $joueurActif['numLicence'];
                $nomComplet = htmlspecialchars($joueurActif['prenom'] . ' ' . $joueurActif['nom']);

                // Notes déjà obtenues par ce joueur
                $listeNotes = getNotesDuJoueur($linkpdo, $licence);

                // Par défaut : non sélectionné, à son poste habituel
                $roleChoisi = '';
                $posteChoisi = $joueurActif['poste'];

                if (!empty($listeChoix[$licence])) {
                    $choix = $listeChoix[$licence];
                    $roleChoisi = $choix['role'];
                    $posteChoisi = $choix['poste'];
                }
            ?>

            <tr>
                <td><?= htmlspecialchars($joueurActif['nom']) ?></td>
                <td><?= htmlspecialchars($joueurActif['prenom']) ?></td>
                <td><?= $joueurActif['poste'] ?></td>
                <td><?= $joueurActif['taille'] ?></td>
                <td><?= $joueurActif['poids'] ?></td>
                <td>
                    <?php foreach ($listeNotes as $ligneNote) { ?>
                        <?= $ligneNote['evaluation'] ?>/5
                    <?php } ?>
                </td>
                <td>
                    <select name="role[<?= htmlspecialchars($licence) ?>]">
                        <option value="">Non sélectionné</option>

                        <?php foreach ($listeRoles as $choixRole) { ?>

                            <option value="<?= $choixRole ?>"
                                <?php
                                    if ($choixRole == $roleChoisi) {
                                        echo 'selected';
                                    }
                                ?>>
                                <?= $choixRole ?>
                            </option>

                        <?php } ?>

                    </select>
                </td>

                <td>
                    <select name="posteMatch[<?= htmlspecialchars($licence) ?>]">

                        <?php foreach ($listePostes as $choixPoste) { ?>

                            <option value="<?= $choixPoste ?>"
                                <?php
                                    if ($choixPoste == $posteChoisi) {
                                        echo 'selected';
                                    }
                                ?>>
                                <?= $choixPoste ?>
                            </option>

                        <?php } ?>

                    </select>
                </td>
            </tr>
        <?php } ?>
    </table>

    <p><input type="submit" value="Voir ma sélection"></p>

    </form>
<?php include('../include/footer.php'); ?>
