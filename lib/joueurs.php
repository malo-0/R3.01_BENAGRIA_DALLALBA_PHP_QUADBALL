<?php
/// récuperer la liste des joueurs grâce à un curseur et une requête SQL
function getJoueurs($linkpdo) {
    $res = $linkpdo->query('SELECT * FROM Joueur ORDER BY nom, prenom');
    $joueurs = $res->fetchAll();
    $res->closeCursor();
    return $joueurs;
}

/// ajouter un joueur grâce à une requête SQL
function ajouterJoueurs($linkpdo, $joueur) {
    $req = $linkpdo->prepare('
        INSERT INTO Joueur (numLicence, nom, prenom, poste, statut, dateNaissance, taille, poids)
        VALUES (:numLicence, :nom, :prenom, :poste, :statut, :dateNaissance, :taille, :poids)';)
    $req->execute($joueur);
}

