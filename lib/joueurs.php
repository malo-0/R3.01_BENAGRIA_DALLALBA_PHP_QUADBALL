<?php
// récuperer la liste des joueurs grâce à un curseur et une requête SQL
function getJoueurs($linkpdo) {
    $res = $linkpdo->query('SELECT * FROM Joueur ORDER BY nom, prenom');
    $joueurs = $res->fetchAll();
    $res->closeCursor();
    return $joueurs;
}

// ajouter un joueur grâce à une requête SQL
function ajouterJoueurs($linkpdo, $joueur) {
    $req = $linkpdo->prepare('
        INSERT INTO Joueur (numLicence, nom, prenom, poste, statut, dateNaissance, taille, poids)
        VALUES (:numLicence, :nom, :prenom, :poste, :statut, :dateNaissance, :taille, :poids)');
    $req->execute($joueur);
}


// Retourne les informations d'un joueur à partir de son num de licence
function getJoueurParLicence($linkpdo, $numLicence) {
    $req = $linkpdo->prepare('SELECT * FROM Joueur WHERE numLicence = :numLicence');
    $req->execute(array('numLicence' => $numLicence));
    return $req->fetch();
}

// Enregistre les nouvelles informations (le numéro de licence ne change pas)
function modifierJoueur($linkpdo, $nouvellesInfos) {
    $req = $linkpdo->prepare('UPDATE Joueur SET nom = :nom, prenom = :prenom, poste = :poste,
        statut = :statut, dateNaissance = :dateNaissance, taille = :taille, poids = :poids
        WHERE numLicence = :numLicence');
    $req->execute($nouvellesInfos);
}

// Compte les feuilles de match où figure un joueur
function compterMatchsDuJoueur($linkpdo, $numLicence) {
    $req = $linkpdo->prepare('SELECT COUNT(*) AS total FROM Participer
        WHERE numLicence = :numLicence');
    $req->execute(array('numLicence' => $numLicence));

    $res = $req->fetch();

    return $res['total'];
}

// Supprime un joueur
function supprimerJoueur($linkpdo, $numLicence) {
    $req = $linkpdo->prepare('DELETE FROM Joueur WHERE numLicence = :numLicence');
    $req->execute(array('numLicence' => $numLicence));
}

