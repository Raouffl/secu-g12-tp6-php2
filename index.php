<?php
session_start(); // pour garder les données d'une page à l'autre (slide 76)

// première visite : on crée le tableau de départ (slides 67 et 66, "!" = NON)
if (!isset($_SESSION['persons'])) {
    // tableau de tableaux associatifs (slides 63 et 64)
    $persons = array(
        array('nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5),
        array('nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10),
        array('nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15)
    );
    $_SESSION['persons'] = $persons; // stocké en session (slide 76)
} else {
    $persons = $_SESSION['persons']; // sinon on reprend celui de la session
}

$lignes = count($persons); // nombre de lignes (slide 65)

// total des points avec un foreach (slide 69)
$points = 0;
foreach ($persons as $person) {
    $points = $points + $person['points']; // accès par clé (slide 64)
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP - Liste des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table>
            <!-- ligne d'entête -->
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
            <?php
            // une ligne <tr> par personne (slides 16, 18 et 28), foreach avec clé (slide 69)
            foreach ($persons as $i => $person) {
                $numero = $i + 1; // le numéro = indice + 1 (slide 66)
                // echo (slides 25 et 26), variable dans des guillemets doubles (slide 61)
                // et concaténation avec le point (slide 60)
                echo "<tr class=\"row\">";
                echo "<td class=\"col_number\">$numero</td>";
                echo "<td class=\"col_text\">" . $person['nom'] . "</td>";
                echo "<td class=\"col_text\">" . $person['prenom'] . "</td>";
                echo "<td class=\"col_number\">" . $person['points'] . "</td>";
                echo "<td class=\"col_chkbox\"><input type=\"checkbox\"></td>";
                echo "</tr>";
            }
            ?>
        </table>

        <!-- résumé : ids p1 et p3 demandés dans l'énoncé -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- chaque bouton est un petit formulaire qui demande une page (slide 6),
             en GET car on n'envoie aucune donnée -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>