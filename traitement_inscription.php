<?php
/**
 * Fichier : traitement_inscription.php
 * Description : Traite les données du formulaire d'inscription et crée un nouveau compte
 */

session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupérer les données
    $nomUtilisateur = mysqli_real_escape_string($connexion, trim($_POST['nomUtilisateur']));
    $email = mysqli_real_escape_string($connexion, trim($_POST['email']));
    $motDePasse = trim($_POST['motDePasse']);
    $confirmMotDePasse = trim($_POST['confirmMotDePasse']);
    
    // Vérifier que les champs ne sont pas vides
    if (empty($nomUtilisateur) || empty($email) || empty($motDePasse)) {
        $_SESSION['erreur'] = "Tous les champs sont obligatoires";
        header("Location: inscription.php");
        exit();
    }
    
    // Vérifier que les mots de passe correspondent
    if ($motDePasse !== $confirmMotDePasse) {
        $_SESSION['erreur'] = "Les mots de passe ne correspondent pas";
        header("Location: inscription.php");
        exit();
    }
    
    // Vérifier la longueur du mot de passe
    if (strlen($motDePasse) < 6) {
        $_SESSION['erreur'] = "Le mot de passe doit contenir au moins 6 caractères";
        header("Location: inscription.php");
        exit();
    }
    
    // Vérifier si l'email existe déjà dans la table spectateur
    $sql = "SELECT idspt FROM spectateur WHERE mail = '$email'";
    $resultat = mysqli_query($connexion, $sql);
    
    if (mysqli_num_rows($resultat) > 0) {
        $_SESSION['erreur'] = "Cet email est déjà utilisé";
        header("Location: inscription.php");
        exit();
    }
    
    // CORRECTION : Crypter le mot de passe
    $motDePasseSecurise = password_hash($motDePasse, PASSWORD_DEFAULT);
    
    // CORRECTION : Utiliser le mot de passe crypté
    $sql = "INSERT INTO spectateur (nomsp, mail, motdepasse) 
            VALUES ('$nomUtilisateur', '$email', '$motDePasseSecurise')";
    
    if (mysqli_query($connexion, $sql)) {
        $_SESSION['succes'] = "Compte créé avec succès ! Vous pouvez vous connecter";
        header("Location: connexion.php");
        exit();
    } else {
        $_SESSION['erreur'] = "Erreur lors de la création du compte: " . mysqli_error($connexion);
        header("Location: inscription.php");
        exit();
    }
}

mysqli_close($connexion);
?>