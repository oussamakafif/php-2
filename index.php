<?php
// Demarrage de la session pour conserver le tableau entre les pages (TP 6 - slide 8).
session_start();

// Initialisation du tableau associatif $persons avec les attributs nom, prenom, points (TP 6 - slide 7).
if (!isset($_SESSION["persons"])) {
    $_SESSION["persons"] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}

// Affectation du tableau de session a la variable demandee $persons (TP 6 - slide 7).
$persons = $_SESSION["persons"];

// Calcul dynamique du nombre de lignes avec count() (TP 6 - affichage initial, slide 7).
$lignes = count($persons);

// Calcul dynamique du total des points avec une boucle foreach (TP 6 - affichage initial, slide 7).
$points = 0;
foreach ($persons as $person) {
    $points += (int) $person["points"];
}
?>
<!DOCTYPE html>
<!-- Structure de page HTML pour afficher les donnees PHP (TP 6 - slide 7). -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <!-- Le tableau contient les personnes presentes dans $persons (TP 6 - slide 7). -->
    <table id="p1">
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($persons as $index => $person): ?>
            <?php $rowId = "p" . ($index + 1); ?>
            <tr class="row" id="<?php echo htmlspecialchars($rowId, ENT_QUOTES, "UTF-8"); ?>">
                <td class="col_number"><?php echo $index + 1; ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["nom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person["prenom"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_number"><?php echo htmlspecialchars((string) $person["points"], ENT_QUOTES, "UTF-8"); ?></td>
                <td class="col_chkbox">
                    <input type="checkbox" name="id" value="<?php echo $index + 1; ?>" form="delete-form">
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <!-- Affichage de $lignes et $points calcules cote serveur (TP 6 - slide 7). -->
        <?php echo $lignes; ?> ligne(s) -
        Total points: <?php echo $points; ?>
    </div>

    <div class="actions">
        <form id="delete-form" action="formDelete.php" method="post">
            <button type="submit" class="btn btn-delete">Supprimer</button>
        </form>
        <a class="btn btn-data" href="dataJson.php">Console Tableau</a>
        <a class="btn btn-add" href="formAdd.php">Ajouter</a>
    </div>
</main>
</body>
</html>
