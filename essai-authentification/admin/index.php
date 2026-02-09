<?php
require("check_admin_authentification.php");
// Script à inclure sur chaque page devant être protégée (accessible uniquement par un admin authentifié)
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Section admin</title>
</head>
<body>

<a href="logout.php">Se déconnecter</a>

<h1>Bonjour, <?php echo $_SESSION["firstname"]; ?></h1>
<!-- On peut récupérer depuis $_SESSION les infos "firstname" et "lastname", qui correspondront bien au compte admin authentifié (car on y avait stocké ces infos lors de la vérification du formulaire) -->

<?php if ($_SESSION["avatar"] != "") { ?>

 <img src="avatar-pictures/<?php echo $_SESSION["avatar"] ?>" />

<?php } ?>

<p>Si vous voyez ceci, c'est que vous êtes authentifié en tant qu'administrateur (ou qu'il y a un problème de sécurité sur ce projet !)</p>
    
</body>
</html>

