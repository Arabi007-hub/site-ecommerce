<?php
session_start();
include("connexionBD.php");
$connexion->exec("SET NAMES utf8mb4");
$connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$lignes = [];
$total = 0;
$req = $connexion->prepare("SELECT nom, prix FROM articles WHERE id = ?");
foreach ($_SESSION['panier'] ?? [] as $id => $qte) {
    $req->execute([(int)$id]);
    if ($a = $req->fetch()) {
        $lignes[] = [(int)$id, $a['nom'], (int)$a['prix'], (int)$qte];
        $total += (int)$a['prix'] * (int)$qte;
    }
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $lignes) {
    $client = trim($_POST['client'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');

    if ($client === '' || $tel === '' || $adresse === '') {
        $message = "Veuillez remplir tous les champs.";
    } else {
        $connexion->beginTransaction();
        $c = $connexion->prepare(
            "INSERT INTO cmd (client, telephone, adresse, total) VALUES (?, ?, ?, ?)");
        $c->execute([$client, $tel, $adresse, $total]);
        $num = $connexion->lastInsertId();
        $l = $connexion->prepare(
            "INSERT INTO cmd_lignes (cmd_id, article_id, quantite, prix) VALUES (?, ?, ?, ?)");
        foreach ($lignes as [$id, $nom, $prix, $qte]) {
            $l->execute([$num, $id, $qte, $prix]);
        }
        $connexion->commit();
        $_SESSION['panier'] = [];
        $lignes = [];
        $message = "Commande n° $num enregistrée. Total : $total FCFA.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Commande</title></head>
<body style="font-family: Arial; margin: 30px">
  <h1>Ma commande</h1>
  <p><b><?= htmlspecialchars($message) ?></b></p>

  <?php if ($lignes): ?>
    <table border="1" cellpadding="8" style="border-collapse: collapse">
      <tr><th>Article</th><th>Prix</th><th>Quantité</th><th>Sous-total</th></tr>
      <?php foreach ($lignes as [$id, $nom, $prix, $qte]): ?>
        <tr><td><?= htmlspecialchars($nom) ?></td><td><?= $prix ?></td>
            <td><?= $qte ?></td><td><?= $prix * $qte ?> FCFA</td></tr>
      <?php endforeach; ?>
    </table>
    <h2>Total : <?= $total ?> FCFA</h2>
    <form method="post">
      Nom : <input name="client" required><br><br>
      Téléphone : <input name="telephone" required><br><br>
      Adresse : <input name="adresse" required><br><br>
      <button>Valider la commande</button>
    </form>
  <?php elseif ($message === ''): ?>
    <p>Votre panier est vide.</p>
  <?php endif; ?>
  <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>