<?php
$remise = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['montant']) && is_numeric($_POST['montant'])) {
    $montant = (float) $_POST['montant'];
    $remise = $montant * 0.10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise 10%</title>
</head>
<body>
    <h1>Calcul d'une remise de 10%</h1>
    <form method="post" action="">
        <label for="montant">Montant :</label>
        <input type="number" step="any" id="montant" name="montant" required>
        <button type="submit">Calculer</button>
    </form>

    <?php if ($remise !== null): ?>
        <p>La remise de 10% est de : <strong><?= htmlspecialchars((string) $remise) ?></strong></p>
    <?php endif; ?>
</body>
</html>