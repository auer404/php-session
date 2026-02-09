<?php
// Le visiteur de cette page est-il authentifié comme admin ?
// - OUI : on le laisse visiter cette page (on ne fait rien)
// - NON : on le "chasse" en-dehors du dossier /admin/

session_start(); // Permet d'avoir accès à $_SESSION

if (!isset($_SESSION["admin"]) || $_SESSION["admin"] != "ok") {
    // Autorisation refusée - l'utilisateur ne peut pas rester sur cette page.
    header("location:../");
    exit();
}

?>