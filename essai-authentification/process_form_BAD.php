<?php

/* Ceci est un exemple de mauvaise approche pour notre vérification des infos du formulaire */

// ! \ Cette version, en plus de se baser sur un algorithme de chiffrement qui n'est plus considéré comme fiable, permet de se connecter sans connaître de mot de passe ! On pourra en fait procéder à une "injection SQL", c'est-à-dire un détournement de la requête elle-même, simplement en manipulant ce que l'on renseignera dans le champ "login" du formulaire.

// ? \ Pour procéder à l'injection, il suffira de connaître UN login valide, et de le renseigner dans le formulaire, suivi de " '# ", ce qui aura pour effet de simuler la fin de l'emplacement prévu pour notre variable, et de mettre la suite de la requête en commentaire (donc de désactiver toute la partie "AND pass = 'vrai_mot_de_passe' ")

// Comment se prémunir contre ça ? Voir exemple "process_form.php"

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

// Récupération BDD pour comparaison (approche directe permise par MD5() )
$req = "SELECT * FROM `utilisateurs_mauvaisexemple` WHERE `login` = '$login' AND `pass` = MD5('$password')"; // On a pu constater lors de l'enregistrement de cette ligne que ce qui était inséré comme mot de passe correspondait à "MD5(mot_de_passe_en_clair)". Selon cette logique on peut imaginer une requête qui fasse directement la vérification. On n'aura qu'à vérifier s'il existe bien une ligne dans la table qui valide cette clause "WHERE".
$res = $connection->query($req);
$valid_accounts = $res->fetchAll();

if (count($valid_accounts) > 0) { // S'il existe (au moins) une ligne correspondant à notre requête, les infos sont valides

    session_start(); // Permet d'avoir accès à $_SESSION

    $_SESSION["admin"] = "ok"; // On établit une session, et on y stocke les informations dont on voudra vérifier la présence sur toutes les pages à protéger.

    //$_SESSION["firstname"] = $found_firstname;
    //$_SESSION["lastname"] = $found_lastname;
}

header("location:admin/");


?>