<?php
/**
 * Fichier : config.php
 * Description : Connexion à la base de données avec création automatique
 */

// Informations de connexion
$serveur = "localhost";
$utilisateur = "root";
$motDePasse = "";
$baseDeDonnees = "gestion_spectacle";

// Créer la connexion
$connexion = mysqli_connect($serveur, $utilisateur, $motDePasse);

// Vérifier la connexion
if (!$connexion) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Créer la base si elle n'existe pas
$sql = "CREATE DATABASE IF NOT EXISTS $baseDeDonnees";
if (!mysqli_query($connexion, $sql)) {
    die("Erreur création base: " . mysqli_error($connexion));
}

// Sélectionner la base
if (!mysqli_select_db($connexion, $baseDeDonnees)) {
    die("Erreur sélection base: " . mysqli_error($connexion));
}

// Définir l'encodage
mysqli_set_charset($connexion, "utf8");

// Créer les tables si elles n'existent pas
$tables = [
    "CREATE TABLE IF NOT EXISTS spectateur (
        idspt INT AUTO_INCREMENT PRIMARY KEY,
        nomsp VARCHAR(100) NOT NULL,
        mail VARCHAR(100) NOT NULL UNIQUE,
        motdepasse VARCHAR(255) NOT NULL
    )",
    
    "CREATE TABLE IF NOT EXISTS spectacle (
        idspc INT AUTO_INCREMENT PRIMARY KEY,
        nomspc VARCHAR(100) NOT NULL
    )",
    
    "CREATE TABLE IF NOT EXISTS salle (
        nums INT AUTO_INCREMENT PRIMARY KEY,
        noms VARCHAR(50) NOT NULL
    )",
    
    "CREATE TABLE IF NOT EXISTS reservation (
        id_reservation INT AUTO_INCREMENT PRIMARY KEY,
        idspt INT,
        idspc INT,
        nums INT,
        date_reservation DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (idspt) REFERENCES spectateur(idspt)
    )"
];

foreach ($tables as $table_sql) {
    if (!mysqli_query($connexion, $table_sql)) {
        die("Erreur création table: " . mysqli_error($connexion));
    }
}

// Insérer les données de base si les tables sont vides
$spectacles_count = mysqli_query($connexion, "SELECT COUNT(*) FROM spectacle");
if (mysqli_fetch_array($spectacles_count)[0] == 0) {
    $spectacles_sql = "INSERT INTO spectacle (nomspc) VALUES 
        ('Concours Cosplay'),
        ('Tournoi Gaming'),
        ('Spectacle Live Action')";
    mysqli_query($connexion, $spectacles_sql);
}

$salles_count = mysqli_query($connexion, "SELECT COUNT(*) FROM salle");
if (mysqli_fetch_array($salles_count)[0] == 0) {
    $salles_sql = "INSERT INTO salle (noms) VALUES 
        ('Salle Principale'),
        ('Salle Cosplay'),
        ('Salle Gaming')";
    mysqli_query($connexion, $salles_sql);
}

?>