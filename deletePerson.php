<?php
// deletePerson.php : supprime la ligne demandée puis retourne sur index.php

session_start(); // pour modifier le tableau en session (slide 76)

// si l'id et le tableau existent (slides 67, 66 et 76)
if (isset($_POST['id']) && isset($_SESSION['persons'])) {

    $id = (int) $_POST['id']; // cast en int (slide 62)

    // l'id affiché commence à 1 et les indices à 0, donc on enlève 1 (slides 63 et 66)
    $index = $id - 1;

    // on vérifie que la ligne existe (slides 66 et 65)
    if ($index >= 0 && $index < count($_SESSION['persons'])) {
        // supprime 1 élément à la position $index (slide 65)
        // et les indices sont recalculés, donc les N° restent à la suite
        array_splice($_SESSION['persons'], $index, 1);
    }
}

// redirection vers index.php
header('Location: index.php');
exit;