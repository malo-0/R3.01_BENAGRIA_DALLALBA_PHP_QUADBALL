<?php
/// Valeurs autorisées dans la base (à gauche) et texte affiché à l'écran (à droite)
function getLieux()
{
    return array('Domicile' => 'Domicile', 'Exterieur' => 'Extérieur');
}

function getResultats()
{
    return array('Victoire' => 'Victoire', 'Defaite' => 'Défaite', 'Nul' => 'Nul');
}

/// Récupérer toutes les rencontres, de la plus récente à la plus ancienne
/// dateAffichee : la date au format français, préparée par MySQL
/// estPassee : 1 si la date du match est passée, 0 sinon
function getRencontres($linkpdo)
{
    $res = $linkpdo->query("SELECT *, DATE_FORMAT(dateHeure, '%d/%m/%Y %H:%i') AS dateAffichee,
            dateHeure < NOW() AS estPassee
        FROM Rencontre
        ORDER BY dateHeure DESC");
    $rencontres = $res->fetchAll();
    $res->closeCursor();
    return $rencontres;
}

/// Récupérer une seule rencontre (renvoie false si elle n'existe pas)
/// dateFormulaire : la date au format attendu par le champ du formulaire (2027-01-16T15:00)
function getRencontre($linkpdo, $idRencontre)
{
    $req = $linkpdo->prepare("SELECT *, DATE_FORMAT(dateHeure, '%d/%m/%Y %H:%i') AS dateAffichee,
            DATE_FORMAT(dateHeure, '%Y-%m-%dT%H:%i') AS dateFormulaire,
            dateHeure < NOW() AS estPassee
        FROM Rencontre
        WHERE idRencontre = :idRencontre");
    $req->execute(array('idRencontre' => $idRencontre));
    $rencontre = $req->fetch();
    $req->closeCursor();
    return $rencontre;
}

/// Donner la date et l'heure actuelles, au même format que le champ du formulaire
function getDateActuelle($linkpdo)
{
    $res = $linkpdo->query("SELECT DATE_FORMAT(NOW(), '%Y-%m-%dT%H:%i') AS dateActuelle");
    $ligne = $res->fetch();
    $res->closeCursor();
    return $ligne['dateActuelle'];
}

/// Ajouter une rencontre : resultat reste vide et feuilleDeMatch vaut FALSE par défaut
function ajouterRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale)
{
    $req = $linkpdo->prepare('INSERT INTO Rencontre (dateHeure, nomEquipeAdverse, lieuDeRencontre, adressePostale)
        VALUES (:dateHeure, :nomEquipeAdverse, :lieuDeRencontre, :adressePostale)');
    $req->execute(array(
        'dateHeure' => $dateHeure,
        'nomEquipeAdverse' => $nomEquipeAdverse,
        'lieuDeRencontre' => $lieuDeRencontre,
        'adressePostale' => $adressePostale
    ));
}

/// Modifier les informations d'une rencontre (sauf son résultat)
function modifierRencontre($linkpdo, $idRencontre, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale)
{
    $req = $linkpdo->prepare('UPDATE Rencontre
        SET dateHeure = :dateHeure, nomEquipeAdverse = :nomEquipeAdverse,
            lieuDeRencontre = :lieuDeRencontre, adressePostale = :adressePostale
        WHERE idRencontre = :idRencontre');
    $req->execute(array(
        'dateHeure' => $dateHeure,
        'nomEquipeAdverse' => $nomEquipeAdverse,
        'lieuDeRencontre' => $lieuDeRencontre,
        'adressePostale' => $adressePostale,
        'idRencontre' => $idRencontre
    ));
}

/// Enregistrer le résultat d'une rencontre
function modifierResultat($linkpdo, $idRencontre, $resultat)
{
    $req = $linkpdo->prepare('UPDATE Rencontre SET resultat = :resultat WHERE idRencontre = :idRencontre');
    $req->execute(array('resultat' => $resultat, 'idRencontre' => $idRencontre));
}

/// Supprimer une rencontre
/// Ses participations sont supprimées d'abord, sinon la clé étrangère bloque la suppression
function supprimerRencontre($linkpdo, $idRencontre)
{
    $req = $linkpdo->prepare('DELETE FROM Participer WHERE idRencontre = :idRencontre');
    $req->execute(array('idRencontre' => $idRencontre));

    $req = $linkpdo->prepare('DELETE FROM Rencontre WHERE idRencontre = :idRencontre');
    $req->execute(array('idRencontre' => $idRencontre));
}

/// Lire un champ envoyé en POST : renvoie un texte vide s'il est absent
function lireChamp($nom)
{
    if (!empty($_POST[$nom])) {
        return $_POST[$nom];
    }
    return '';
}

/// Vérifier les champs du formulaire : renvoie un tableau de messages, vide si tout est bon
function verifierRencontre($linkpdo, $dateHeure, $nomEquipeAdverse, $lieuDeRencontre, $adressePostale)
{
    $erreurs = array();
    $i = 0;

    /// Les deux dates sont au même format : on peut comparer directement les textes
    if (empty($dateHeure)) {
        $erreurs[$i] = 'La date et l\'heure sont obligatoires.';
        $i++;
    } elseif ($dateHeure <= getDateActuelle($linkpdo)) {
        $erreurs[$i] = 'La date du match doit être dans le futur.';
        $i++;
    }

    if (empty($nomEquipeAdverse)) {
        $erreurs[$i] = 'Le nom de l\'équipe adverse est obligatoire.';
        $i++;
    }
    if (empty($adressePostale)) {
        $erreurs[$i] = 'L\'adresse est obligatoire.';
        $i++;
    }
    if (!array_key_exists($lieuDeRencontre, getLieux())) {
        $erreurs[$i] = 'Le lieu doit être Domicile ou Extérieur.';
        $i++;
    }

    return $erreurs;
}
