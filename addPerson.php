<?php
// addPerson.php : ajoute la personne puis retourne sur index.php

session_start(); // pour retrouver $_SESSION (slide 76)

// si les 3 champs ont été envoyés (slides 67 et 76)
if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['points'])) {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $pts = (int) $_POST['points']; // le formulaire envoie du texte, donc cast en int (slide 62)

    // on ignore si nom ou prénom vide (slide 66)
    if ($nom != '' && $prenom != '') {
        // on ajoute à la fin du tableau (slide 63), chaque personne est un tableau associatif (slide 64)
        $_SESSION['persons'][] = array(
            'nom' => $nom,
            'prenom' => $prenom,
            'points' => $pts
        );
    }
}

// redirection vers index.php, pas de echo avant
header('Location: index.php');
exit;