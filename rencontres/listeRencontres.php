<?php
/// Connexion à la base (crée la variable $linkpdo)
require __DIR__ . '/../lib/connexion.php';

/// Fonctions SQL sur les rencontres
require __DIR__ . '/../lib/rencontres.php';

/// Récupérer toutes les rencontres dans un tableau
$rencontres = getRencontres($linkpdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des matchs</title>
</head>
<body>
    <h1>Liste des matchs</h1>
    <p><a href="ajouterRencontre.php">Ajouter un match</a></p>

    <table border="1">
        <?php // Ligne d'en-tête : les titres des colonnes ?>
        <tr>
            <th>Date et heure</th><th>Équipe adverse</th><th>Lieu</th><th>Adresse</th>
            <th>Résultat</th><th>Feuille validée</th><th>Actions</th>
        </tr>
        <?php // Une ligne par match : $data contient le match en cours ?>
        <?php foreach ($rencontres as $data) { ?>
        <tr>
            <?php // MySQL donne 2027-01-16 15:00:00, on affiche 16/01/2027 15:00 ?>
            <td><?= date('d/m/Y H:i', strtotime($data['dateHeure'])) ?></td>
            <td><?= htmlspecialchars($data['nomEquipeAdverse']) ?></td>
            <td><?= getLieux()[$data['lieuDeRencontre']] ?></td>
            <td><?= htmlspecialchars($data['adressePostale']) ?></td>
            <td>
                <?php // Le résultat est vide (NULL) tant qu'il n'a pas été saisi
                if ($data['resultat'] !== null) {
                    echo getResultats()[$data['resultat']];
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
</body>
</html>
