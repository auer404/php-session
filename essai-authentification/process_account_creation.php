<?php

// 1) Vérification : ce script se place-t-il bien après une validation de formulaire ?
if (
       !isset($_POST["login"])
    || !isset($_POST["password"])
    || !isset($_POST["password2"])
    || !isset($_POST["firstname"])
    || !isset($_POST["lastname"])
    ) {
    header("location:create-account.html");
    exit();
}

// 2) Nettoyage + stockage des données (trim enlève les espaces en début et fin de chaîne)

$login = trim($_POST["login"]);
$password = trim($_POST["password"]);
$password2 = trim($_POST["password2"]);
$firstname = trim($_POST["firstname"]);
$lastname = trim($_POST["lastname"]);

// 3) Vérification : chaque champ a-t-il été correctement renseigné ? (Pas de valeurs vides ou constituées uniquement d'espaces)
if (
       $login == ""
    || $password == ""
    || $password2 == ""
    || $firstname == ""
    || $lastname == ""
    ) {
    header("location:create-account.html");
    exit();
}

// 4) Vérification : correspondance des mots de passe

if ($password != $password2) {
    header("location:create-account.html");
    exit();
}

// On n'oublie pas de chiffrer le mot de passe !
$password = password_hash($password , PASSWORD_DEFAULT );

echo "Données OK";

// 5) Vérification et téléversement de l'éventuelle image d'avatar

// VOIR : https://www.w3schools.com/php/php_file_upload.asp

$final_avatar_filename = "";

if ($_FILES["avatar"]["name"] != "") { // Vérification : une image a-t-elle été choisie ?

$target_dir = "admin/avatar-pictures/";
$target_file = $target_dir . basename($_FILES["avatar"]["name"]);
echo $target_file . "<br><br>";
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
// Check if image file is a actual image or fake image
//if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["avatar"]["tmp_name"]);
  if(
    $check !== false
    &&
    ($check["mime"] == "image/png" || $check["mime"] == "image/jpeg")
    && ($imageFileType == "png" || $imageFileType == "jpg" || $imageFileType == "jpeg")
    ) {
    echo "Le fichier est une image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
    echo "Le fichier n'est pas au bon format.";
    $uploadOk = 0;
  }
//}

if (file_exists($target_file)) { // On ne veut pas écraser un fichier précédemment uploadé portant le même nom...
    // ! \ Peut-on traiter ce souci autement ?
    // -> oui, en manipulant le nom du fichier final de manière à ce qu'il contienne au moins un élément garanti unique.
  echo "Un fichier existe déjà sous ce nom.";
  $uploadOk = 0;
}

if ($_FILES["avatar"]["size"] > 500000) {
  echo "Fichier trop volumineux.";
  $uploadOk = 0;
}

// Procéder au téléversement si tous les critères sont respectés :

if ($uploadOk == 0) {
  echo "Erreur";
// si OK, on essaie de lancer le téléversement
} else {
  if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $target_file)) {
    echo "Le fichier ". htmlspecialchars( basename( $_FILES["avatar"]["name"])). " a été téléversé";

    $final_avatar_filename = htmlspecialchars( basename( $_FILES["avatar"]["name"]));

  } else {
    echo "Erreur de téléversement";
  }
}

}

// Requête vers la BDD pour enregistrer le nouveau compte :

// Connexion à la BDD

$db_server = "localhost";
$db_username = "root";
$db_password = "root"; // ou "" ?
$db_name = "essai-authentification";

$connection = new PDO("mysql:host=$db_server;dbname=$db_name", $db_username, $db_password);

$req = "INSERT INTO `utilisateurs` (`login` , `pass` , `firstname` , `lastname` , `avatar`) VALUES ( ? , ? , ? , ? , ?)";
$res = $connection->prepare($req);
$res -> execute( [ $login , $password , $firstname , $lastname , $final_avatar_filename ] );

// Une fois que tout est traité, on redirige vers la page de connexion :

header("location:./"); // ou "location:index.html"


?>