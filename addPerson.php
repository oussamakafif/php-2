<?php
// Demarrage de la session pour modifier $persons depuis une autre page (TP 6 - slide 8).
session_start();

// Verification de la methode POST et validation obligatoire cote serveur (TP 6 - validation de formulaire, slide 8).
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

$nom = isset($_POST["nom"]) ? trim((string) $_POST["nom"]) : "";
$prenom = isset($_POST["prenom"]) ? trim((string) $_POST["prenom"]) : "";
$pointsValue = isset($_POST["points"]) ? trim((string) $_POST["points"]) : "";

$validPoints = filter_var($pointsValue, FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 0],
]);

// On n'accepte une insertion que si tous les champs sont valides (validation PHP cote serveur).
if ($nom !== "" && $prenom !== "" && $validPoints !== false) {
    if (!isset($_SESSION["persons"]) || !is_array($_SESSION["persons"])) {
        $_SESSION["persons"] = [];
    }

    // Ajout dans $persons sous forme de tableau associatif (TP 6 - slide 7).
    $_SESSION["persons"][] = [
        "nom" => $nom,
        "prenom" => $prenom,
        "points" => (int) $validPoints,
    ];
}

// Redirection demandee apres traitement avec header Location (TP 6 - slide 8).
header("Location: index.php");
exit;
