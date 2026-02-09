<?php

/* Ceci est un exemple de mauvaise approche pour notre vérification des infos du formulaire. Elle montre cependant comment éviter le plus gros souci : exposition aux injections SQL */

if (!isset($_POST["login"]) || !isset($_POST["password"])) {

    echo "<p>Erreur : informations du formulaire manquantes !</p>";

    exit(); // Abandon du script, on ne dispose pas des informations à vérifier, ce qui implique d'ailleurs une mauvaise utilisation de ce script : aucune validation de formulaire n'a amené l'utilisateur ici.
    
}

$login = $_POST["login"];
$password = $_POST["password"]; // ! \ Version claire, à chiffrer pour espérer trouver une correspondance dans la BDD

// Connexion à la BDD

$db_server = "localhost";
$db_username = "root";
$db_password = "root"; // ou "" ?
$db_name = "essai-authentification";

$connection = new PDO("mysql:host=$db_server;dbname=$db_name", $db_username, $db_password);

// ? \ PROTECTION ANTI-INJECTION ICI, VIA REQUÊTE PRÉPARÉE

// Récupération BDD pour comparaison (approche directe permise par MD5() )
$req = "SELECT * FROM `utilisateurs_mauvaisexemple` WHERE `login` = ? AND `pass` = MD5(?)"; // Ici : plus d'insertion directe de nos variables : on les "joindra" à notre requête à l'étape suivante.

$res = $connection->prepare($req); // prepare() au lieu de query()
$res -> execute( [$login , $password] ); // On fournit, sous forme de tableau, les valeurs qui devront remplacer nos "?" (dans le bon ordre)

// ? \ FIN DES MODIFS

$valid_accounts = $res->fetchAll();

if (count($valid_accounts) > 0) { // S'il existe (au moins) une ligne correspondant à notre requête, les infos sont valides

    session_start(); // Permet d'avoir accès à $_SESSION

    $_SESSION["admin"] = "ok"; // On établit une session, et on y stocke les informations dont on voudra vérifier la présence sur toutes les pages à protéger.

    //$_SESSION["firstname"] = $found_firstname;
    //$_SESSION["lastname"] = $found_lastname;
}

header("location:admin/");


?>