<?php
// Demarrage de la session pour partager les donnees avec deletePerson.php (TP 6 - slide 9).
session_start();

// Recuperation des lignes cochees envoyees avec le formulaire POST (TP 6 - slide 9).
$ids = [];
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id"])) {
    $submittedIds = is_array($_POST["id"]) ? $_POST["id"] : [$_POST["id"]];
    foreach ($submittedIds as $submittedId) {
        if (ctype_digit((string) $submittedId)) {
            $ids[] = (int) $submittedId;
        }
    }
}
?>
<!DOCTYPE html>
<!-- Formulaire de suppression (TP 6 - slide 9). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container form-container">
    <h1>Supprimer une personne</h1>
    <form action="deletePerson.php" method="post">
        <!-- Champ demande dans l'enonce avec le nom exact id (TP 6 - slide 9). -->
        <label for="id">ID:</label>
        <input type="number" id="id" name="id" min="1" step="1"
               value="<?php echo count($ids) === 1 ? $ids[0] : ""; ?>" required>

        <div class="actions">
            <button type="submit" class="btn btn-delete">Supprimer</button>
            <a class="btn btn-cancel" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
