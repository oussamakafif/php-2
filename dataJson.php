<?php
// Demarrage de la session pour utiliser les donnees affichees dans index.php (TP 6 - slide 10).
session_start();

if (!isset($_SESSION["persons"]) || !is_array($_SESSION["persons"])) {
    $_SESSION["persons"] = [];
}

$persons = $_SESSION["persons"];
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += (int) $person["points"];
}

// Encodage JSON des trois variables demandees $persons, $lignes et $points (TP 6 - slide 10).
$json = json_encode([
    "persons" => $persons,
    "lignes" => $lignes,
    "points" => $points,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>
<!DOCTYPE html>
<!-- Affichage JSON cote serveur (TP 6 - slide 10). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container form-container">
    <h1>Console Tableau</h1>
    <pre id="json"><?php echo htmlspecialchars($json, ENT_QUOTES, "UTF-8"); ?></pre>
    <div class="actions">
        <a class="btn btn-cancel" href="index.php">Retour</a>
    </div>
</main>
</body>
</html>
