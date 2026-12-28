
<?php
session_start();
/**
 * insertion.php - Enregistre un nouveau client dans la table clients
 * puis affiche un message de notification (via la page de connexion).
 */
  include("connexionBD.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $email = trim($_POST['email']);

    // Sécuriser le mot de passe
    $passwrd = password_hash(
        $_POST['passwrd'],
        PASSWORD_DEFAULT
    );

    $requete = $connexion->prepare(
        "INSERT INTO clients
        (nom, prenom, adresse, ville, email, passwrd)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    try {

        $requete->execute([
            $nom,
            $prenom,
            $adresse,
            $ville,
            $email,
            $passwrd
        ]);

        echo "Inscription réussie !";

        echo '<br><a href="connexion.php">Se connecter</a>';

    } catch (PDOException $e) {

        echo "Erreur : cet e-mail existe peut-être déjà.";

    }

}

?>

<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
      


</head>

<body>
     <a href="accueil.php">Retour à l'accueil</a>
</body>


</html>


