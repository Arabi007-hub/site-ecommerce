

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
      


</head>

<body>
<header>


    <img src="photos/banniere2.jpg" alt="Logo du site" width="100%" height="100">
   
</header>
     <nav>
    <a href="accueil.php">Retour à l'accueil</a>
    <a href="recherche.php">Recherche</a>
    <a href="tri.php">Tri</a>
</nav>




  <?php
  session_start();
   include("connexionBD.php");
  //sélectionner les articles de la base de données
$requete = $connexion->query(
    "SELECT id,photo,prix FROM articles"
);
  echo "<table>";
  $i = 0;
  while ($donnees = $requete->fetch()) {
      if ($i % 4 == 0) {
          echo "<tr>";
      }
      echo "<td>";
      echo '<a href="catalogue.php?id=' . (int)$donnees['id'] . '">';
      echo '<img src="photos/' . htmlspecialchars($donnees['photo']) . '" alt="photo" width="150"></a><br>';
      echo '<strong>prix : ' . htmlspecialchars($donnees['prix']) . '</strong>';
      echo "</td>";
      $i++;
      if ($i % 4 == 0) {
          echo "</tr>";
      }
  }
  if ($i % 4 != 0) {
      echo "</tr>";
  }
  echo "</table>";
  ?>


</body>
</html>
  
