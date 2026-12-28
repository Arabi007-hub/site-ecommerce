<?php
session_start();
include("connexionBD.php");
$types = ["Electronique", "Electromenager", "Vetement", "Jouet"];
$type = $_POST['type'] ?? $types[0];

$req = $connexion->prepare(
    "SELECT nom, type, prix FROM articles WHERE type = ?
     ORDER BY CAST(prix AS UNSIGNED)"
);
$req->execute([$type]);
?>
<meta charset="utf-8">
<h1>Tri des articles par type</h1>
<form method="post" action="tri.php">
  <select name="type">
    <?php foreach ($types as $t): ?>
      <option <?= $t === $type ? 'selected' : '' ?>><?= $t ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Trier</button>
</form>

<h2>Résultats</h2>
<table border="1" cellpadding="8">
  <tr><th>Nom</th><th>Type</th><th>Prix</th></tr>
  <?php while ($a = $req->fetch()): ?>
    <tr>
      <td><?= htmlspecialchars($a['nom'] ?? '') ?></td>
      <td><?= htmlspecialchars($a['type'] ?? '') ?></td>
      <td><?= htmlspecialchars($a['prix']) ?> FCFA</td>
    </tr>
  <?php endwhile; ?>
</table>