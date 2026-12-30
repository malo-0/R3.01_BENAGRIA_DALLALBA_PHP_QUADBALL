<?php
function getJoueurs($linkpdo)
{
    $res = $linkpdo->query('SELECT * FROM Joueur ORDER BY nom, prenom');
    $joueurs = $res->fetchAll();
    $res->closeCursor();
    return $joueurs;
}

