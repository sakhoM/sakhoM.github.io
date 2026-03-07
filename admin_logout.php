<?php
/**
 * Fichier : admin_logout.php
 * Description : Déconnexion administrateur
 */

session_start();

// Détruire seulement la session admin
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_logged']);

// Message de confirmation
$_SESSION['admin_success'] = "Déconnexion réussie";

// Rediriger vers la page de login admin
header("Location: admin_login.php");
exit();
?>