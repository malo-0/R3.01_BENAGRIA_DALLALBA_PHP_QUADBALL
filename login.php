<?php
session_start();

/// Identifiant et mot de passe attendus (crée $loginEntraineur et $mdpEntraineur)
require('lib/identifiants.php');

$erreur = '';
$loginSaisi = '';

/// Le formulaire a été envoyé
if (isset($_POST['connecter'])) {

    if (!empty($_POST['login']) && !empty($_POST['mdp'])) {
        $loginSaisi = $_POST['login'];

        if ($loginSaisi === $loginEntraineur && $_POST['mdp'] === $mdpEntraineur) {
            /// On retient dans la session que l'entraîneur est connecté
            $_SESSION['id'] = $loginEntraineur;

            /// Jeton CSRF : un texte aléatoire, ajouté ensuite dans chaque formulaire
            $token = openssl_random_pseudo_bytes(64);
            $_SESSION['token'] = bin2hex($token);
            $_SESSION['tokenexpire'] = time() + 3600;

            header('Location: joueurs/listeJoueurs.php');
            exit;
        }
    }

    /// Même message dans tous les cas, pour ne pas révéler si le login existe
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="corps" class="connexion">
        <h1>Gestion de l'équipe de quadball</h1>

        <?php if (!empty($erreur)) { ?>
            <p class="erreur"><?= $erreur ?></p>
        <?php } ?>

        <form action="login.php" method="post">
            <p>
                <label for="login">Identifiant</label>
                <input type="text" id="login" name="login" value="<?= htmlspecialchars($loginSaisi) ?>" required>
            </p>
            <p>
                <label for="mdp">Mot de passe</label>
                <input type="password" id="mdp" name="mdp" required>
            </p>
            <p><input type="submit" name="connecter" value="Se connecter"></p>
        </form>
    </div>
</body>
</html>
