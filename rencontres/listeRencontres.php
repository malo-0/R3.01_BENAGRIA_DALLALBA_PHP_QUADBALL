<?php
/// Page réservée à l'entraîneur connecté
require('../lib/verifSession.php');

/// Connexion à la base (crée la variable $linkpdo)
require('../lib/connexion.php');

/// Fonctions SQL sur les rencontres
require('../lib/rencontres.php');

/// Récupérer toutes les rencontres dans un tableau
$rencontres = getRencontres($linkpdo);

/// Textes à afficher pour les lieux et les résultats
$listeLieux = getLieux();
$listeResultats = getResultats();

/// Affichage de la page
$titre = 'Liste des matchs';
include('../include/header.php');
?>
    <h1>Liste des matchs</h1>
    <p><a href="ajouterRencontre.php">Ajouter un match</a></p>

    <table>
        <?php // Ligne d'en-tête : les titres des colonnes ?>
        <tr>
            <th>Date et heure</th><th>Équipe adverse</th><th>Lieu</th><th>Adresse</th>
            <th>Résultat</th><th>Feuille validée</th><th>Actions</th>
        </tr>
        <?php // Une ligne par match : $data contient le match en cours ?>
        <?php foreach ($rencontres as $data) { ?>
        <tr>
            <?php // MySQL donne 2027-01-16 15:00:00, dateAffichee contient 16/01/2027 15:00 ?>
            <td><?= $data['dateAffichee'] ?></td>
            <td><?= htmlspecialchars($data['nomEquipeAdverse']) ?></td>
            <td><?= $listeLieux[$data['lieuDeRencontre']] ?></td>
            <td><?= htmlspecialchars($data['adressePostale']) ?></td>
            <td>
                <?php // Le résultat est vide (NULL) tant qu'il n'a pas été saisi
                if (!empty($data['resultat'])) {
                    echo $listeResultats[$data['resultat']];
                } elseif ($data['estPassee'] == 1) {
                    echo 'À saisir';
                } else {
                    echo 'À venir';
                } ?>
            </td>
            <td>
                <?php if ($data['feuilleDeMatch'] == 1) {
                    echo 'Oui';
                } else {
                    echo 'Non';
                } ?>
            </td>
            <td>
                <?php // Match joué : on saisit le résultat. Match à venir : on peut le modifier ou le supprimer ?>
                <?php
                    if ($data['estPassee'] == 1) { ?>
                        <a href="saisirResultat.php?id=<?= $data['idRencontre'] ?>">Saisir le résultat</a>
                <?php } else { ?>
                        <a href="modifierRencontre.php?id=<?= $data['idRencontre'] ?>">Modifier</a>
                        <a href="supprimerRencontre.php?id=<?= $data['idRencontre'] ?>">Supprimer</a>
                <?php } ?>

                <?php // Lien vers la feuille, pour tous les matchs ?>
                <a href="../feuilles/consulterFeuille.php?idRencontre=<?= $data['idRencontre'] ?>">
                    Feuille de match
                </a>
            </td>
        </tr>
        <?php } // fin de la boucle ?>
    </table>
<?php include('../include/footer.php'); ?>
