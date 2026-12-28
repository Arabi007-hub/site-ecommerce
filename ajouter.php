<?php
include("connexionBD.php");

$insert = $connexion->prepare("INSERT INTO articles (photo, prix) VALUES (?, ?)");

foreach (glob("images/*.{jpg}", GLOB_BRACE) as $fichier) {
    $insert->execute([basename($fichier), 1000]);
    echo basename($fichier) . " ajouté<br>";
}
?>