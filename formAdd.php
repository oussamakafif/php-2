<?php
// Demarrage de la session pour respecter le principe de partage des variables (TP 6 - slide 8).
session_start();
?>
<!DOCTYPE html>
<!-- Formulaire HTML pour inserer une personne (TP 6 - slide 8). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container form-container">
    <h1>Ajouter une personne</h1>
    <form action="addPerson.php" method="post">
        <!-- Champ demandant le nom avec le nom exact impose (TP 6 - slide 8). -->
        <label for="nom">Nom:</label>
        <input type="text" id="nom" name="nom" required>

        <!-- Champ demandant le prenom avec le nom exact impose (TP 6 - slide 8). -->
        <label for="prenom">Prénom:</label>
        <input type="text" id="prenom" name="prenom" required>

        <!-- Champ demandant les points avec le nom exact impose (TP 6 - slide 8). -->
        <label for="points">Points:</label>
        <input type="number" id="points" name="points" min="0" step="1" required>

        <div class="actions">
            <button type="submit" class="btn btn-add">Ajouter</button>
            <a class="btn btn-cancel" href="index.php">Annuler</a>
        </div>
    </form>
</main>
</body>
</html>
