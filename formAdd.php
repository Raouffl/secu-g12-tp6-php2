<?php
// formAdd.php : formulaire d'ajout d'une personne (affichage seulement)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP - Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_form">
        <!-- envoi en POST vers addPerson.php, lu avec $_POST (slides 6 et 76) -->
        <form action="addPerson.php" method="post">
            <!-- les name (nom, prenom, points) sont imposés par l'énoncé,
                 ce sont les clés de $_POST (slide 76) -->
            <div class="form_line">
                <label class="form_label" for="nom">Nom:</label>
                <input class="form_field" type="text" id="nom" name="nom" required>
            </div>
            <div class="form_line">
                <label class="form_label" for="prenom">Prénom:</label>
                <input class="form_field" type="text" id="prenom" name="prenom" required>
            </div>
            <div class="form_line">
                <label class="form_label" for="points">Points:</label>
                <input class="form_field" type="number" id="points" name="points" min="0" required>
            </div>

            <div class="form_buttons">
                <button type="submit" class="btn-edit">Ajouter</button>
                <!-- Annuler : retour à index.php sans rien envoyer -->
                <a href="index.php" class="btn-edit">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>