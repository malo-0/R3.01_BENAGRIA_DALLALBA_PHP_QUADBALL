<?php

require __DIR__ . '/config.php';

/// Connexion au serveur MySQL
try {
    $linkpdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8mb4", $login, $mdp);
}
///Capture erreurs quand connexion
catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}