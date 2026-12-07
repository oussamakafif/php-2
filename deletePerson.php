<?php
// Demarrage de la session pour modifier $persons depuis une autre page (TP 6 - slide 9).
session_start();

// Validation obligatoire du parametre POST id cote serveur (TP 6 - slide 9).
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: index.php");
    exit;
}

$idValue = filter_var($_POST["id"], FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1],
]);

if ($idValue !== false) {
    $index = (int) $idValue - 1;

    // Suppression dynamique de la ligne selectionnee avec array_splice().
    if (isset($_SESSION["persons"]) && is_array($_SESSION["persons"]) && isset($_SESSION["persons"][$index])) {
        array_splice($_SESSION["persons"], $index, 1);
    }
}

// Redirection demandee apres suppression avec header Location (TP 6 - slide 9).
header("Location: index.php");
exit;
