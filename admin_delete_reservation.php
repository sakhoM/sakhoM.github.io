<?php
/**
 * Fichier : admin_delete_reservation.php
 * Description : Supprime une réservation (AJAX)
 */

session_start();
require_once 'config.php';

// Vérifier admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_logged'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
    exit();
}

// Vérifier méthode
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit();
}

// Récupérer l'ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Vérifier si la réservation existe
    $check_sql = "SELECT id_reservation FROM reservation WHERE id_reservation = $id";
    $check_result = mysqli_query($connexion, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Supprimer la réservation
        $delete_sql = "DELETE FROM reservation WHERE id_reservation = $id";
        
        if (mysqli_query($connexion, $delete_sql)) {
            echo json_encode(['success' => true, 'message' => 'Réservation supprimée']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur SQL: ' . mysqli_error($connexion)]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Réservation non trouvée']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
}

mysqli_close($connexion);
?>