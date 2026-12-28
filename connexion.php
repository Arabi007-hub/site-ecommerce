 <?php
 
   include("connexionBD.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>

<body>

<h1>Connexion client</h1>

<form action="traitement.php" method="POST">

    <label>E-mail :</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Mot de passe :</label>
    <input type="password" name="passwrd" required>
    <br><br>

    <button type="submit">
        Se connecter
    </button>

</form>

<p>
    Pas encore de compte ?
    <a href="inscription.php">S'inscrire</a>
</p>
</p>
    <a href="accueil.php">Retour à l'accueil</a>

</body>
</html>
