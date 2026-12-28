<?php
//Pour se connecter a la base des donnees
try{
  $connexion=new PDO("mysql:host=localhost;dbname=bdventes","root","");
  }catch(Exception $e){
    die('Erreur:'.$e->getMessage()) ;}
?>
