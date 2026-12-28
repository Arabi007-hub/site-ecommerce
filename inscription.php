<?php
session_start();
/**
 * inscription.php - Formulaire de création de compte client (6 champs).
 * Action du formulaire : insertion.php
 */
  include("connexionBD.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
</head>

<body>

<h1>Créer un compte client</h1>

<form action="insertion.php" method="POST">

    <label>Nom :</label>
    <input type="text" name="nom" required>
    <br><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" required>
    <br><br>

    <label>Adresse :</label>
    <input type="text" name="adresse" required>
    <br><br>

    <label>Ville :</label>
    <input type="text" name="ville" required>
    <br><br>

    <label>E-mail :</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Mot de passe :</label>
    <input type="password" name="passwrd" required>
    <br><br>

    <button type="submit">
        S'enregistrer
    </button>

</form>
  <p><a href="accueil.php">Retour à l'accueil</a></p>

</body>
</html>