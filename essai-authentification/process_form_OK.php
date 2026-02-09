<?php

/* Pour notre système d'authentification, il faut :

- Pouvoir comparer l'identifiant et le mdp saisis par l'utilisateur dans le formulaire de connexion, avec ce qui existe dans notre table utilisateurs côté BDD.

-> On doit trouver ce même identifiant et ce même mdp dans la même ligne de la table

-> On doit réussir cette comparaison alors que le mdp n'est JAMAIS stocké "en clair" dans la BDD. Il sera chiffré de manière irréversible. Puisqu'on ne pourra jamais déchiffrer ce qui est dans la BDD, il faudra chiffrer ce qui est saisi par l'utilisateur pour faire nos comparaions.

*/

//var_dump($_POST); // <-- Données du formulaire

if (!isset($_POST["login"]) || !isset($_POST["password"])) {

    echo "<p>Erreur : informations du formulaire manquantes !</p>";

    exit(); // Abandon du script, on ne dispose pas des informations à vérifier, ce qui implique d'ailleurs une mauvaise utilisation de ce script : aucune validation de formulaire n'a amené l'utilisateur ici.
    
}

$login = $_POST["login"];
$password = $_POST["password"]; // ! \ Version claire, à chiffrer pour espérer trouver une correspondance dans la BDD

// $test_hash = password_hash($password, PASSWORD_DEFAULT);
// echo $test_hash;
// if (password_verify($password, $test_hash)) {
//     echo "Les fonctions hash / verify marchent correctement";
// }
// Note : si on a chiffré le mot de passe via mySQL et qu'on cherche à le vérifier dans notre script PHP, on risque de ne jamais valider la comparaison. Idéalement le mot de passe serait chiffré également via un script PHP (page de création de compte) pour s'assurer de la cohérence du système (algorithme identique pour la chiffrement). C'est ce qu'on a simulé ici : remplacement manuel de ce qui était en BDD par $test_hash, qui est une "mise à jour" compréhensible par notre script ci-dessous.

// Connexion à la BDD

$db_server = "localhost";
$db_username = "root";
$db_password = "root"; // ou "" ?
$db_name = "essai-authentification";

$connection = new PDO("mysql:host=$db_server;dbname=$db_name", $db_username, $db_password);

// Récupération BDD pour comparaison
$req = "SELECT * FROM `utilisateurs`";
$res = $connection->query($req);

// ? \ Ici on n'utilise pas de requêtes préparées (voir process_form.php) car ce n'est pas nécessaire : la requête en elle-même ne fait pas référence à quoi que ce soit qui ait pu être saisi directement par un utilisateur

// $accounts = tableau renfermant toutes les lignes de notre table utilisateurs. On doit maintenant vérifier si on y trouve des infos correspondant aux identifiants renseignés dans le formulaire
$accounts = $res->fetchAll(PDO::FETCH_ASSOC);

$authentification_ok = false;

foreach($accounts as $account) {
// En JS : for (let account of accounts) {}

// Pour re-vérifier comment trouver dans $account le login et le mot de passe
// echo "<hr><pre>";    
// var_dump($account);
// echo "</pre>";

$found_login = $account["login"];
$found_password = $account["pass"];

if ($found_login == $login && password_verify($password, $found_password)) {
    // On a trouvé une correspondance -> l'utilisateur a fourni des identifiants valides
    $authentification_ok = true;

    $found_firstname = $account["firstname"];
    $found_lastname = $account["lastname"];
    $found_avatar = $account["avatar"];
}

}

// A ce stade, si $authentification_ok est true, notre utilisateur doit avoir accès aux parties protégées du site.

if ($authentification_ok) {

    session_start(); // Permet d'avoir accès à $_SESSION

    $_SESSION["admin"] = "ok"; // On établit une session, et on y stocke les informations dont on voudra vérifier la présence sur toutes les pages à protéger.

    $_SESSION["firstname"] = $found_firstname;
    $_SESSION["lastname"] = $found_lastname;
    $_SESSION["avatar"] = $found_avatar;

}

header("location:admin/");


?>