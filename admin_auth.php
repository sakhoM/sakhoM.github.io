<?php
/**
 * Fichier : admin_auth.php
 * Description : Authentification administrateur
 */

session_start();

// Identifiants admin (à remplacer par une table dans la base de données)
$admin_credentials = [
    'username' => 'admin',
    'password' => 'admin123' // À changer en production
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['admin_username']);
    $password = trim($_POST['admin_password']);
    
    // Vérification simple
    if ($username === $admin_credentials['username'] && 
        $password === $admin_credentials['password']) {
        
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Administrateur';
        $_SESSION['admin_logged'] = true;
        
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $_SESSION['admin_error'] = "Identifiants administrateur incorrects";
        header("Location: admin_login.php");
        exit();
    }
} else {
    header("Location: admin_login.php");
    exit();
}
?>