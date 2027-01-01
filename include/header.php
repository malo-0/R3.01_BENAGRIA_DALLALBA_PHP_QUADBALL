<?php /// Début commun à toutes les pages. La page doit avoir créé $titre avant de l'inclure ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include('../include/menu.php'); ?>

    <div id="corps">
