<?php
// Retourner le match dont on prépare la feuille
function getRencontrePourFeuille($linkpdo, $idRencontre) {
    $req = $linkpdo->prepare('SELECT * FROM Rencontre
        WHERE idRencontre = :idRencontre');
    $req->execute(array('idRencontre' => $idRencontre));

    return $req->fetch();
}

// Retourner uniquement les joueurs actifs
function getJoueursActifs($linkpdo) {
    $req = $linkpdo->query("SELECT * FROM Joueur
        WHERE statut = 'Actif'
        ORDER BY nom, prenom");
    return $req->fetchAll();
}

// Retourne les notes d'un joueur de manière décroissante
function getNotesDuJoueur($linkpdo, $numLicence) {
    $req = $linkpdo->prepare('SELECT Participer.evaluation
        FROM Participer, Rencontre
        WHERE Participer.idRencontre = Rencontre.idRencontre
        AND Participer.numLicence = :numLicence
        AND Participer.evaluation IS NOT NULL
        ORDER BY Rencontre.dateHeure DESC');
    $req->execute(array('numLicence' => $numLicence));

    return $req->fetchAll();
}