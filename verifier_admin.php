<?php
/**
 * Fichier : verifier_admin.php
 * Description : Vérifie si l'utilisateur est administrateur
 * À inclure au début de chaque page admin
 */

session_start();

// Fonction pour vérifier si l'utilisateur est admin
function estAdminConnecte() {
    return isset($_SESSION['admin_id']) && 
           isset($_SESSION['admin_logged']) && 
           $_SESSION['admin_logged'] === true;
}

// Fonction pour rediriger si non admin
function redirigerSiNonAdmin() {
    if (!estAdminConnecte()) {
        // Si c'est un utilisateur normal, on le redirige vers l'accueil
        if (isset($_SESSION['idspt'])) {
            $_SESSION['erreur'] = "Accès réservé aux administrateurs";
            header("Location: accueil.php");
        } else {
            // Sinon, vers la page de connexion
            $_SESSION['erreur'] = "Veuillez vous connecter en tant qu'administrateur";
            header("Location: connexion.php");
        }
        exit();
    }
}

// Vérification rapide (pour les pages qui nécessitent d'être admin)
function verifierAdmin() {
    if (!estAdminConnecte()) {
        return false;
    }
    return true;
}
?>