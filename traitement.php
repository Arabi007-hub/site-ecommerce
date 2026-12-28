<?php
session_start();
/**
 * traitement.php - Compare l'e-mail et le mot de passe saisis avec la table clients.
 *  - succès  -> redirection vers commandes.php
 *  - échec   -> redirection vers connexion.php
 */
  include("connexionBD.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = trim($_POST['email']);
    $passwrd = $_POST['passwrd'];

    $requete = $connexion->prepare(
        "SELECT * FROM clients WHERE email = ?"
    );

    $requete->execute([$email]);

    $client = $requete->fetch(PDO::FETCH_ASSOC);

    if ($client && password_verify(
        $passwrd,
        $client['passwrd']
    )) {

        session_regenerate_id(true);

        $_SESSION['client_id'] = $client['id'];

        $_SESSION['client_nom'] = $client['nom'];

        header("Location: commandes.php");

        exit();

    } else {

        header("Location: connexion.php");

        exit();

    }

}

?>