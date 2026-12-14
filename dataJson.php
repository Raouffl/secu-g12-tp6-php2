<?php
session_start();

$persons = $_SESSION['persons'] ?? [];
$lignes  = count($persons);
$points  = 0;
foreach ($persons as $person) {   
    $points += $person['points'];
}

//slide 131 : json_encode
$json = json_encode([
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form_page">
        <pre><?php echo htmlspecialchars($json); ?></pre>
        <div class="form_buttons">
            <a href="index.php" class="btn-blue">Retour</a>
        </div>
    </div>
</body>
</html>