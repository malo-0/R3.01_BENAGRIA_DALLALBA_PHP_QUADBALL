<?php

require('config.php');

/// Connexion au serveur MySQL
try {
    $linkpdo = new PDO("mysql:host=$serveur;dbname=$bd", $login, $mdp);
}
///Capture erreurs quand connexion
catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}