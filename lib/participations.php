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

// Retourner les notes d'un joueur de manière décroissante (match le plus récent au plus ancien)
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

// Retourner les joueurs déjà inscrits sur la feuille d'un match
function getFeuilleEnregistree($linkpdo, $idRencontre) {
    $req = $linkpdo->prepare('SELECT * FROM Participer
        WHERE idRencontre = :idRencontre');
    $req->execute(array('idRencontre' => $idRencontre));

    return $req->fetchAll();
}

// Remplacer l'ancienne feuille du match par la nouvelle sélection
function enregistrerFeuille($linkpdo, $idRencontre, $listeChoix) {
    // 1. On efface l'ancienne feuille
    $suppression = $linkpdo->prepare('DELETE FROM Participer
        WHERE idRencontre = :idRencontre');
    $suppression->execute(array('idRencontre' => $idRencontre));

    // 2. On ajoute chaque joueur sélectionné
    $ajout = $linkpdo->prepare('INSERT INTO Participer
        (numLicence, idRencontre, titulaire, posteOccupe)
        VALUES (:numLicence, :idRencontre, :titulaire, :posteOccupe)');

    foreach ($listeChoix as $licence => $choix) {

        // La base enregistre 1 pour titulaire et 0 pour remplaçant
        $estTitulaire = 0;

        if ($choix['role'] == 'Titulaire') {
            $estTitulaire = 1;
        }

        $ajout->execute(array(
            'numLicence'  => $licence,
            'idRencontre' => $idRencontre,
            'titulaire'   => $estTitulaire,
            'posteOccupe' => $choix['poste']
        ));
    }

    // 3. On note que la feuille du match est validée
    $validation = $linkpdo->prepare('UPDATE Rencontre SET feuilleDeMatch = 1
        WHERE idRencontre = :idRencontre');
    $validation->execute(array('idRencontre' => $idRencontre));
}

// Retourner la feuille d'un match avec les noms des joueurs, titulaires en premier
function getDetailFeuille($linkpdo, $idRencontre) {
    $req = $linkpdo->prepare('SELECT Participer.numLicence, Joueur.nom, Joueur.prenom,
            Participer.titulaire, Participer.posteOccupe, Participer.evaluation
        FROM Participer, Joueur
        WHERE Participer.numLicence = Joueur.numLicence
        AND Participer.idRencontre = :idRencontre
        ORDER BY Participer.titulaire DESC, Participer.posteOccupe, Joueur.nom');
    $req->execute(array('idRencontre' => $idRencontre));

    return $req->fetchAll();
}

// Enregistrer la note d'un joueur pour un match
function enregistrerNote($linkpdo, $idRencontre, $numLicence, $note) {
    $req = $linkpdo->prepare('UPDATE Participer
        SET evaluation = :evaluation
        WHERE idRencontre = :idRencontre
        AND numLicence = :numLicence');

    $req->execute(array(
        'evaluation'  => $note,
        'idRencontre' => $idRencontre,
        'numLicence'  => $numLicence
    ));
}