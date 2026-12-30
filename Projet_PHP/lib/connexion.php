<?php
$serveur = 'localhost';
$bd = 'PROJET_PHP';
$login = 'root';
$mdp = '$iutinfo';

///Connexion au serveur MySQL
try {
    $linkpdo = new PDO("mysql:host=$serveur;dbname=$bd;charset=utf8mb4", $login, $mdp);
}
///Capture des erreurs éventuelles
catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}