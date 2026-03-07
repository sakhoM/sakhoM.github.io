<?php
/**
 * Fichier : traitement_connexion.php
 * Description : Vérifie les identifiants et authentifie l'utilisateur OU l'admin
 */

session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupérer les données
    $email = mysqli_real_escape_string($connexion, trim($_POST['email']));
    $motDePasse = trim($_POST['motDePasse']);
    
    // Vérifier que les champs ne sont pas vides
    if (empty($email) || empty($motDePasse)) {
        $_SESSION['erreur'] = "Veuillez remplir tous les champs";
        header("Location: connexion.php");
        exit();
    }
    
    // ==================== VÉRIFICATION ADMIN ====================
    // Identifiants admin (utilisez le même formulaire de connexion)
    $admin_credentials = [
        'email' => 'admin@spectacle.com',    // ← Email admin
        'password' => 'admin123'             // ← Mot de passe admin
    ];
    
    // Si c'est l'admin qui se connecte
    if ($email === $admin_credentials['email'] && $motDePasse === $admin_credentials['password']) {
        // Créer la session admin
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Administrateur Principal';
        $_SESSION['admin_email'] = $admin_credentials['email'];
        $_SESSION['admin_role'] = 'superadmin';
        $_SESSION['admin_logged'] = true;
        
        // Rediriger vers le dashboard admin
        header("Location: admin_dashboard_final.php");
        exit();
    }
    // ==================== FIN VÉRIFICATION ADMIN ====================
    
    // Chercher l'utilisateur dans la table spectateur (CODE EXISTANT)
    $sql = "SELECT idspt, nomsp, mail, motdepasse FROM spectateur WHERE mail = '$email'";
    $resultat = mysqli_query($connexion, $sql);
    
    // Vérifier si l'utilisateur existe
    if (mysqli_num_rows($resultat) == 1) {
        $utilisateur = mysqli_fetch_assoc($resultat);
        
        // Vérifier le mot de passe
        if (password_verify($motDePasse, $utilisateur['motdepasse'])) {
            // CORRECTION : Variables de session cohérentes
            $_SESSION['idspt'] = $utilisateur['idspt'];
            $_SESSION['nomsp'] = $utilisateur['nomsp'];  // Changé pour correspondre à accueil.php
            $_SESSION['mail'] = $utilisateur['mail'];    // Changé pour correspondre à accueil.php
            
            // Rediriger vers l'accueil
            header("Location: accueil.php");
            exit();
        } else {
            // Mot de passe incorrect
            $_SESSION['erreur'] = "Email ou mot de passe incorrect";
            header("Location: connexion.php");
            exit();
        }
    } else {
        // Utilisateur non trouvé
        $_SESSION['erreur'] = "Email ou mot de passe incorrect";
        header("Location: connexion.php");
        exit();
    }
    
} else {
    header("Location: connexion.php");
    exit();
}

mysqli_close($connexion);
?>