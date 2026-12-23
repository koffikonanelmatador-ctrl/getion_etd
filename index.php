
<?php
session_start();

// if (!isset($_SESSION["depenses"])) {
//     $_SESSION["depenses"] = [
//         ["categorie" => "Transport", "montant" => 0],
//         ["categorie" => "Nourriture", "montant" => 0],
//         ["categorie" => "Internet", "montant" => 0]
//     ];
// }

// Ajouter une dépense
if (isset($_POST["ajouter"])) {
    $categorie = trim($_POST["categorie"] ?? "");
    $montant = $_POST["montant"] ?? "";

    if ($categorie !== "" && is_numeric($montant) && $montant > 0) {
        $_SESSION["depenses"][] = [
            "categorie" => $categorie,
            "montant" => (float) $montant
        ];
    }
}

// Supprimer une dépense
if (isset($_POST["supprimer"])) {
    $index = (int) $_POST["index"];

    if (isset($_SESSION["depenses"][$index])) {
        unset($_SESSION["depenses"][$index]);
    }
}

$depenses = $_SESSION["depenses"];

$total = 0;
foreach ($depenses as $depense) {
    $total += $depense["montant"];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des dépenses</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<h1>Gestion des dépenses étudiant</h1>

<h2>Ajouter une dépense</h2>

<form method="POST">
    <input type="text" name="categorie"
           placeholder="Nom de la dépense" required>

    <input type="number" name="montant"
           placeholder="Montant en FCFA" min="1" required>

    <button type="submit" name="ajouter">Ajouter</button>
</form>

<h2>Mes dépenses</h2>

<?php foreach ($depenses as $index => $depense): ?>

    <p>
        <?= htmlspecialchars($depense["categorie"]) ?>
        : <?= $depense["montant"] ?> FCFA

        <form method="POST" style="display:inline;">
            <input type="hidden" name="index"
                   value="<?= $index ?>">
            <button type="submit" name="supprimer">
                Supprimer
            </button>
        </form>
    </p>

<?php endforeach; ?>

<h3>Total : <?= $total ?> FCFA</h3>

</body>
</html>

