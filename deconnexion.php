<?php
/// On récupère la session en cours, puis on la détruit
session_start();
unset($_SESSION['id']);
unset($_SESSION['token']);
session_destroy();

header('Location: login.php');
exit;
