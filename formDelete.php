<?php
// formDelete.php : formulaire pour supprimer une personne par son ID

session_start(); // pour lire la session (slide 76)

// on récupère le nombre de lignes pour limiter le champ ID (slides 67 et 65)
if (isset($_SESSION['persons'])) {
    $lignes = count($_SESSION['persons']);
} else {
    $lignes = 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP - Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_form">
        <!-- envoi en POST vers deletePerson.php (slide 6) -->
        <form action="deletePerson.php" method="post">
            <div class="form_line">
                <!-- name="id" imposé par l'énoncé, lu avec $_POST['id'] (slide 76) -->
                <label class="form_label" for="id">ID:</label>
                <!-- max = nombre de lignes, écrit par PHP avec echo (slide 25) -->
                <input class="form_field" type="number" id="id" name="id"
                       min="1" max="<?php echo $lignes; ?>" required>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-edit">Supprimer</button>
                <!-- Annuler : retour à index.php sans rien envoyer -->
                <a href="index.php" class="btn-edit">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>