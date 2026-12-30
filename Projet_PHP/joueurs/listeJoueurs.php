<?php
require __DIR__ . '/../lib/connexion.php';
require __DIR__ . '/../lib/joueurs.php';

$joueurs = getJoueurs($linkpdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des joueurs</title>
</head>
<body>
    <h1>Liste des joueurs</h1>
    <table border="1">
        <tr>
            <th>Licence</th><th>Nom</th><th>Prénom</th><th>Poste</th><th>Statut</th>
            <th>Naissance</th><th>Taille (cm)</th><th>Poids (kg)</th>
        </tr>
        <?php foreach ($joueurs as $data) { ?>
        <tr>
            <td><?= htmlspecialchars($data['numLicence']) ?></td>
            <td><?= htmlspecialchars($data['nom']) ?></td>
            <td><?= htmlspecialchars($data['prenom']) ?></td>
            <td><?= $data['poste'] ?></td>
            <td><?= $data['statut'] ?></td>
            <td><?= $data['dateNaissance'] ?></td>
            <td><?= $data['taille'] ?></td>
            <td><?= $data['poids'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>