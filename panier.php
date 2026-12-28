<?php
session_start();
include("connexionBD.php");
$connexion->exec("SET NAMES utf8mb4");

if (isset($_POST['supprimer'])) {
    unset($_SESSION['panier'][$_POST['supprimer']]);
}
if (isset($_POST['vider'])) {
    unset($_SESSION['panier']);
}

$panier = $_SESSION['panier'] ?? [];
$total = 0;
$req = $connexion->prepare("SELECT nom, prix FROM articles WHERE id = ?");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Panier</title>
</head>
<body style="font-family: Arial; margin: 30px">
  <h1>Mon panier</h1>

  <?php if (!$panier): ?>
    <p>Votre panier est vide.</p>
  <?php else: ?>
    <form method="post" action="panier.php">
      <table border="1" cellpadding="8" style="border-collapse: collapse">
        <tr><th>Nom</th><th>Prix</th><th>Quantité</th><th>Sous-total</th><th>Action</th></tr>
        <?php foreach ($panier as $id => $qte):
            $req->execute([$id]);
            $a = $req->fetch();
            if (!$a) { continue; }
            $sous = $a['prix'] * $qte;
            $total += $sous;
        ?>
          <tr>
            <td><?= htmlspecialchars($a['nom'] ?? '') ?></td>
            <td><?= $a['prix'] ?> FCFA</td>
            <td><?= $qte ?></td>
            <td><?= $sous ?> FCFA</td>
            <td><button name="supprimer" value="<?= $id ?>">Supprimer</button></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <h2>Total : <?= $total ?> FCFA</h2>
      <button name="vider" value="1">Vider le panier</button>
    </form>
    <p><a href="commande.php">Passer la commande</a></p>
  <?php endif; ?>

  <p><a href="index.php">Continuer mes achats</a></p>
   <p><a href="accueil.php">Consulter l'accueil</a></p>

</body>
</html>