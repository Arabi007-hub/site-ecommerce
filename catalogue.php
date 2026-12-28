
<?php
session_start();
include("connexionBD.php");

// Article en vente
$articles = [
    [
    'id'          => 3,
    'photo'       => 'chemise.jpg',
    'description' => "Chemise de marque française de la maison Cartier, de couleur bleu ciel "
                   . "teinté de lin, une taille de 43. Cette chemise féminine est très jolie, "
                   . "couplée avec nos choix de marque Nike.",
    'prix'        => 15000
],
[
     'id'          => 8,
    'photo'       => 'cafetiere.jpg',
    'description' => "Machine à café automatique avec broyeur et buse va."
                   ."Cette machine à café est idéale pour les amateurs de café "
                   . "qui souhaitent préparer des boissons de qualité à la maison.",
    'prix'        => 70000
    ],
    [
     'id'          => 1,
    'photo'       => 'machine1.jpg',
    'description' => "Lave-linge à chargement frontal, 7 kg, 1200 tours/min, classe énergétique A+++, couleur blanc. "
                   . "Cette machine à laver est idéale pour les familles nombreuses "
                   . "ou les personnes ayant besoin de laver de grandes quantités de linge.",
    'prix'        => 100000
    ],
    [ 'id'          => 2,
    'photo'       => 'machine2.jpg',
    'description' => "Lave-linge LG 8 kg avec moteur inverter silencieux."
                   . "Cette machine à laver est idéale pour les familles nombreuses "
                   . "ou les personnes ayant besoin de laver de grandes quantités de linge.",
    'prix'        => 100000
],
[
     'id'          => 6,
    'photo'       => 'congelateur.jpg',
    'description' => "Congélateur coffre 200 L, idéal pour conserver via."
                   . "Cette machine à laver est idéale pour les familles nombreuses "
                   . "ou les personnes ayant besoin de laver de grandes quantités de linge.",
    'prix'        => 150000
],
 [
     'id'          => 19,
    'photo'       => 'construction.jpg',
    'description' => "Coffret de 500 briques compatibles, à partir de 6 ."
                   . "Cet ensemble de briques est idéal pour les enfants "
                   . "qui aiment construire et créer des structures.",
    'prix'        => 180000
],
 [    'id'          => 5,
    'photo'       => 'cuisiniere.jpg',
    'description' => "Cuisinière 4 feux avec four, allumage automatique,"
                   . "Cette cuisinière est idéale pour les familles nombreuses "
                   . "ou les personnes qui aiment cuisiner à la maison.",
    'prix'        => 30000
    ],
     [ 'id'          => 13,
    'photo'       => 'dell.jpg',
    'description' => "Dell Inspiron 15, Intel Core i5, 8 Go de RAM, SSD ."
                   . "Cet ordinateur portable est idéal pour les étudiants et les professionnels "
                   . "qui ont besoin d'un ordinateur portable puissant et fiable.",
    'prix'        => 290000
 ],
 [     'id'          => 4,
    'photo'       => 'frigo.jpg',
    'description' => "Réfrigérateur combiné 250 L, froid ventilé, faible."
                   . "Ce réfrigérateur est idéal pour les familles nombreuses "
                   . "ou les personnes qui ont besoin de beaucoup d'espace de stockage.",
    'prix'        => 95000
    ],
    [    'id'          => 7,
    'photo'       => 'frigo2.jpg',
    'description' => "Réfrigérateur double porte 400 L, distributeur d'eau et de glaçons, classe énergétique A+++, couleur inox. "
                   . "Ce réfrigérateur est idéal pour les familles nombreuses "
                   . "ou les personnes qui ont besoin de beaucoup d'espace de stockage.",
    'prix'        => 180000
    ],
    [    'id'          => 11,
    'photo'       => 'hp_pavillon.jpg',
    'description' => "HP Pavilion 15, processeur Intel Core i5, 8 Go de RAM, SSD 256 Go, écran Full HD 15,6 pouces. "
                   . "Cet ordinateur portable est idéal pour les étudiants et les professionnels "
                   . "qui ont besoin d'un ordinateur portable puissant et fiable.",
    'prix'        => 275000
    ],
    [    'id'          => 12,
    'photo'       => 'hp_red.jpg',
    'description' => "HP couleur rouge, écran tactile 14 pouces, Intel Core i3, 8 Go de RAM, SSD 256 Go. "
                   . "Cet ordinateur portable est idéal pour les étudiants et les professionnels "
                   . "qui ont besoin d'un ordinateur portable puissant et fiable.",
    'prix'        => 300000
    ],
    [    'id'          => 9,
    'photo'       => 'laptop.jpg',
    'description' => "Ordinateur portable 15,6 pouces, 8 Go de RAM, SSD 256 Go. "
                   . "Cet ordinateur portable est idéal pour les étudiants et les professionnels "
                   . "qui ont besoin d'un ordinateur portable puissant et fiable.",
    'prix'        => 300000
    ],
     [   'id'          => 14,
    'photo'       => 'macbook.jpg',
    'description' => "Apple MacBook, écran Retina 13 pouces, 8 Go de RAM, SSD 256 Go, processeur Intel Core i5. "
                   . "Cet ordinateur portable est idéal pour les étudiants et les professionnels "
                   . "qui ont besoin d'un ordinateur portable puissant et fiable.",
    'prix'        => 400000
    ],
     [   'id'          => 10,
    'photo'       => 'pc.jpg',
    'description' => "Ordinateur de bureau complet : unité centrale, écran, clavier et souris. Processeur Intel Core i5, 8 Go de RAM, disque dur 1 To. "
                   . "Cet ordinateur de bureau est idéal pour les professionnels et les étudiants "
                   . "qui ont besoin d'un ordinateur puissant et fiable.",
    'prix'        => 225000
    ],
     [   'id'          => 21,
    'photo'       => 'polo.jpg',
    'description' => "Polo 100 % coton, coupe droite, coloris au choix."
                   . "Ce polo est idéal pour les hommes qui aiment porter des vêtements confortables "
                   . "et élégants au quotidien.",
    'prix'        => 9000
    ],
     [    'id'          => 18,
    'photo'       => 'poupee.jpg',
    'description' => "Poupée de 40 cm avec vêtements amovibles."
                   . "Cette poupée est idéale pour les enfants qui aiment jouer à la poupée "
                   . "et développer leur imagination.",
    'prix'        => 8000
    ],
     [
        'id'          => 20,
    'photo'       => 'robe.jpg',
    'description' => "Robe longue élégante, tissu léger, disponible en plusieurs tailles et couleurs."
                   . "Cette robe est idéale pour les occasions spéciales "
                   . "ou pour les femmes qui aiment porter des vêtements élégants au quotidien.",
    'prix'        => 25000
     ],
     [
        'id'          => 15,
    'photo'       => 's6.jpg',
    'description' => "Smartphone Samsung Galaxy S6, 32 Go, appareil photo 16 MP, écran Super AMOLED 5,1 pouces. "
                   . "Ce smartphone est idéal pour les utilisateurs qui souhaitent un appareil performant "
                   . "avec un excellent appareil photo et un écran de qualité.",
    'prix'        => 300000
     ],
     [
        'id'          => 16,
    'photo'       => 'surface.jpg',
    'description' => "Tablette hybride Microsoft Surface avec clavier détachable, écran tactile 12,3 pouces, processeur Intel Core i5, 8 Go de RAM, SSD 256 Go. "
                   . "Cette tablette hybride est idéale pour les professionnels et les étudiants "
                   . "qui ont besoin d'un appareil polyvalent et puissant.",
    'prix'        => 400000
     ],
     [
        'id'          => 17,
    'photo'       => 'voiture_rc.jpg',
    'description' => "Voiture radiocommandée tout-terrain, batterie rech."
                   . "Cette voiture radiocommandée est idéale pour les enfants "
                   . "qui aiment jouer avec des véhicules télécommandés.",
    'prix'        =>  12000

],
     ];
     $id = (int)($_GET['id'] ?? 0);
$article = null;
foreach ($articles as $a) {
    if ($a['id'] === $id) { $article = $a; }
}
if (!$article) { header("Location: index.php"); exit; }

$message = "";

// Traitement du formulaire d'ajout au panier
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $quantite = (int) ($_POST['quantite'] ?? 0);

    if ($quantite >= 1 && $quantite <= 10) {
        $id = $article['id'];
        if (!isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id] = 0;
        }
        $_SESSION['panier'][$id] += $quantite;
        $message = "$quantite article(s) ajouté(s) au panier.";
    } else {
        $message = "Quantité invalide.";
    }
}

$totalArticles = array_sum($_SESSION['panier'] ?? []);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue</title>
    <style>
        body      { font-family: Verdana, sans-serif; color: #555; }
        .page     { width: 850px; margin: auto; }
        header    { display: flex; justify-content: space-between;
                    border-bottom: 2px solid #334; padding: 10px; }
        header h2 { color: #b0457a; margin: 0; }
        .contenu  { display: flex; gap: 25px; padding: 30px 10px; }
        .photo img{ width: 180px; }
        .desc     { width: 320px; font-size: 14px; text-align: justify; }
        .prix     { color: #b0457a; font-size: 18px; font-weight: bold; }
        .commande { width: 260px; font-size: 14px; border-bottom: 2px solid #999;
                    padding-bottom: 15px; }
        .commande form { border-top: 1px solid #ccc; padding-top: 10px; }
        .message  { color: green; }
    </style>
</head>
<body>
<div class="page">
    <header>
    <img src="photos/banniere2.jpg" alt="Logo du site" width="100%" height="100">
    </header>


    <div class="contenu">
        <div class="photo">
            <img src="photos/<?= htmlspecialchars(basename($article['photo'])) ?>">
        </div>

        <div class="desc">
            <p><?= htmlspecialchars($article['description']) ?></p>
            <p class="prix">PRIX : <?= $article['prix'] ?> FCFA</p>
        </div>

        <div class="commande">
            <p>Livraison rapide (EX...)<br>
               Paiement sur place :<br>
               N'Djamena - Tchad.</p>

            <form method="post" action="catalogue.php?id=<?= (int)$article['id'] ?>">
                <label for="quantite">Quantité :</label>
                <select name="quantite" id="quantite">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <br><br>
                <button type="submit" name="ajouter">Ajouter au panier</button>
            </form>

            <p class="message"><?= htmlspecialchars($message) ?></p>
            <p><a href="panier.php">Voir mon panier (<?= $totalArticles ?> article(s))</a></p>
            <p><a href="index.php">Retour à la liste des articles</a></p>
            <p><a href="accueil.php">Retour à l'accueil</a></p>
            
        </div>
    </div>
</div>
</body>
</html>