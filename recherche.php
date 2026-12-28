<?php
session_start();
include("connexionBD.php");
$connexion->exec("SET NAMES utf8mb4");

$min = $_POST['min'] ?? '';
$max = $_POST['max'] ?? '';
$resultats = null;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_numeric($min) || !is_numeric($max)) {
        $erreur = "Veuillez saisir les deux prix.";
    } elseif ($min > $max) {
        $erreur = "Prix Min doit être inférieur à Prix Max.";
    } else {
        $req = $connexion->prepare(
            "SELECT nom, prix FROM articles
             WHERE CAST(prix AS UNSIGNED) BETWEEN ? AND ?
             ORDER BY id"
        );
        $req->execute([(int)$min, (int)$max]);
        $resultats = $req->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Recherche</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    form { background: #f4f4f4; padding: 20px; display: inline-block; }
    input { padding: 8px; margin-right: 20px; }
    button { padding: 9px 18px; background: #f0904a; color: white;
             border: 0; border-radius: 4px; cursor: pointer; }
    table { margin-top: 30px; width: 500px; border: 1px solid #555; }
    th, td { border: 1px solid #555; padding: 4px 8px; text-align: left; }
  </style>
</head>
<body>
  <form method="post" action="recherche.php">
    <label>Prix Min:</label>
    <input type="number" name="min" min="0" value="<?= htmlspecialchars($min) ?>" required>
    <label>Prix Max:</label>
    <input type="number" name="max" min="0" value="<?= htmlspecialchars($max) ?>" required>
    <button type="submit">Rechercher</button>
  </form>

  <p style="color:red"><?= $erreur ?></p>

  <?php if ($resultats !== null): ?>
    <?php if (empty($resultats)): ?>
      <p>Aucun article trouvé.</p>
    <?php else: ?>
      <table>
        <tr><th>Nom</th><th>Prix</th></tr>
        <?php foreach ($resultats as $a): ?>
          <tr>
            <td><?= htmlspecialchars($a['nom'] ?? '') ?></td>
            <td><?= htmlspecialchars($a['prix']) ?> FCFA</td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  <?php endif; ?>
</body>
</html>