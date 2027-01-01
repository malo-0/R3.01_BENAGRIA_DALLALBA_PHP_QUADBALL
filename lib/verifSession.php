<?php
/// À inclure tout en haut de chaque page protégée
session_start();

/// Personne n'est connecté : retour à la page de connexion
if (empty($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}

/// Un formulaire a été envoyé : il doit contenir le jeton créé à la connexion (protection CSRF)
if (!empty($_POST)) {

    if (empty($_POST['token']) || $_POST['token'] != $_SESSION['token']) {
        die('Erreur : ce formulaire n\'est pas valide. <a href="../login.php">Se reconnecter</a>');
    }

    if (time() > $_SESSION['tokenexpire']) {
        die('Erreur : ce formulaire a expiré. <a href="../login.php">Se reconnecter</a>');
    }
}

/// Le jeton reste valable une heure après l'affichage de la dernière page
$_SESSION['tokenexpire'] = time() + 3600;
