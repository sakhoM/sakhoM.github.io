<?php
/**
 * Fichier : admin_spectacles.php
 * Description : Gestion complète des spectacles (CRUD)
 */

session_start();
require_once 'config.php';

// Vérifier admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_logged'] !== true) {
    header("Location: connexion.php");
    exit();
}

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ajouter un spectacle
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $nom = mysqli_real_escape_string($connexion, trim($_POST['nom']));
        $description = mysqli_real_escape_string($connexion, trim($_POST['description'] ?? ''));
        
        if (!empty($nom)) {
            $sql = "INSERT INTO spectacle (nomspc, description) VALUES ('$nom', '$description')";
            if (mysqli_query($connexion, $sql)) {
                $_SESSION['success'] = "Spectacle ajouté avec succès";
            } else {
                $_SESSION['error'] = "Erreur lors de l'ajout : " . mysqli_error($connexion);
            }
        }
    }
    
    // Modifier un spectacle
    if (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $id = intval($_POST['id']);
        $nom = mysqli_real_escape_string($connexion, trim($_POST['nom']));
        $description = mysqli_real_escape_string($connexion, trim($_POST['description'] ?? ''));
        
        $sql = "UPDATE spectacle SET nomspc = '$nom', description = '$description' WHERE idspc = $id";
        if (mysqli_query($connexion, $sql)) {
            $_SESSION['success'] = "Spectacle modifié avec succès";
        } else {
            $_SESSION['error'] = "Erreur lors de la modification : " . mysqli_error($connexion);
        }
    }
    
    // Supprimer un spectacle
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id = intval($_POST['id']);
        
        // Vérifier s'il y a des réservations pour ce spectacle
        $check_sql = "SELECT COUNT(*) as count FROM reservation WHERE idspc = $id";
        $check_result = mysqli_query($connexion, $check_sql);
        $check_data = mysqli_fetch_assoc($check_result);
        
        if ($check_data['count'] > 0) {
            $_SESSION['error'] = "Impossible de supprimer ce spectacle : des réservations y sont associées";
        } else {
            $sql = "DELETE FROM spectacle WHERE idspc = $id";
            if (mysqli_query($connexion, $sql)) {
                $_SESSION['success'] = "Spectacle supprimé avec succès";
            } else {
                $_SESSION['error'] = "Erreur lors de la suppression : " . mysqli_error($connexion);
            }
        }
    }
    
    // Redirection pour éviter le rechargement du formulaire
    header("Location: admin_spectacles.php");
    exit();
}

// Récupérer tous les spectacles
$sql = "SELECT s.*, 
        (SELECT COUNT(*) FROM reservation r WHERE r.idspc = s.idspc) as nb_reservations
        FROM spectacle s
        ORDER BY s.nomspc";
$result = mysqli_query($connexion, $sql);
$spectacles = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Statistiques
$stats = [
    'total' => count($spectacles),
    'avec_reservations' => 0,
    'sans_reservations' => 0
];

foreach ($spectacles as $spectacle) {
    if ($spectacle['nb_reservations'] > 0) {
        $stats['avec_reservations']++;
    } else {
        $stats['sans_reservations']++;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Spectacles | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .spectacles-container {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Header */
        .spectacles-header {
            background: linear-gradient(135deg, 
                rgba(255, 107, 107, 0.15), 
                rgba(255, 193, 7, 0.15));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .spectacles-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(255, 107, 107, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 193, 7, 0.2) 0%, transparent 50%);
            z-index: -1;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .header-title h1 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #fff, #e8eaf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-title p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
        }
        
        /* Boutons Premium */
        .btn-premium {
            padding: 14px 28px;
            border-radius: 12px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }
        
        .btn-premium:hover::before {
            left: 100%;
        }
        
        .btn-warning-premium {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }
        
        .btn-warning-premium:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(255, 107, 107, 0.4);
        }
        
        .btn-success-premium {
            background: linear-gradient(135deg, #00c853, #00b248);
            color: white;
            box-shadow: 0 8px 25px rgba(0, 200, 83, 0.3);
        }
        
        .btn-success-premium:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 200, 83, 0.4);
        }
        
        /* Statistiques */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b, #ffca28);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #ffca28;
        }
        
        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e8eaf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 10px 0;
            line-height: 1;
        }
        
        .stat-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        /* Tableau des spectacles */
        .spectacles-table-container {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 40px;
        }
        
        .table-header {
            padding: 25px 30px;
            background: linear-gradient(135deg, 
                rgba(255, 107, 107, 0.1), 
                rgba(255, 193, 7, 0.1));
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-header h3 {
            font-size: 1.4rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .table-info {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .spectacles-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .spectacles-table thead {
            background: rgba(13, 27, 42, 0.8);
        }
        
        .spectacles-table th {
            padding: 22px 25px;
            text-align: left;
            font-weight: 600;
            color: white;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            background: rgba(13, 27, 42, 0.95);
            backdrop-filter: blur(10px);
        }
        
        .spectacles-table td {
            padding: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.3s ease;
        }
        
        .spectacles-table tbody tr:hover {
            background: rgba(255, 193, 7, 0.05) !important;
            transform: scale(1.005);
        }
        
        /* Cellules spectacle */
        .spectacle-cell {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .spectacle-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ff6b6b, #ffca28);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
        }
        
        .spectacle-info h4 {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .spectacle-info p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            max-width: 300px;
        }
        
        .spectacle-id {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            font-family: 'Courier New', monospace;
        }
        
        /* Badges */
        .reservation-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .reservation-badge.has-reservations {
            background: rgba(0, 200, 83, 0.1);
            border-color: rgba(0, 200, 83, 0.3);
            color: #00c853;
        }
        
        .reservation-badge.no-reservations {
            background: rgba(255, 171, 0, 0.1);
            border-color: rgba(255, 171, 0, 0.3);
            color: #ffab00;
        }
        
        /* Actions */
        .actions-cell {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-action {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .btn-action:hover {
            transform: translateY(-5px) scale(1.1);
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #00c853, #00b248);
            color: white;
            box-shadow: 0 8px 25px rgba(0, 200, 83, 0.3);
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
            color: white;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 10000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .modal-content {
            background: rgba(13, 27, 42, 0.95);
            border-radius: 24px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modalSlideIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        .modal-header {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .modal-header h2 {
            color: white;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-input, .form-textarea {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-input:focus, .form-textarea:focus {
            outline: none;
            border-color: #ff6b6b;
            background: rgba(255, 107, 107, 0.05);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
        }
        
        /* Messages */
        .message {
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .message-success {
            background: rgba(0, 200, 83, 0.1);
            border: 1px solid rgba(0, 200, 83, 0.3);
            color: #00c853;
        }
        
        .message-error {
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: #ff6b6b;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .spectacles-container {
                margin-left: 0;
                padding: 20px;
            }
            
            .spectacles-table {
                display: block;
                overflow-x: auto;
            }
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .actions-cell {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <?php 
    $sidebar_file = 'admin_sidebar_final.php';
    if (file_exists($sidebar_file)) {
        include $sidebar_file;
    } else {
        echo '<!-- Sidebar non trouvée -->';
    }
    ?>
    
    <!-- Contenu Principal -->
    <div class="spectacles-container">
        <!-- Header -->
        <div class="spectacles-header">
            <div class="header-content">
                <div class="header-title">
                    <h1><i class="fas fa-theater-masks"></i> Gestion des Spectacles</h1>
                    <p>Créez, modifiez et gérez tous les spectacles disponibles</p>
                </div>
                <div>
                    <button class="btn-premium btn-warning-premium" onclick="openAddModal()">
                        <i class="fas fa-plus-circle"></i>
                        <span>Nouveau Spectacle</span>
                    </button>
                    <a href="admin_dashboard_final.php" class="btn-premium" style="background: rgba(255,255,255,0.1); color: white; margin-left: 15px;">
                        <i class="fas fa-arrow-left"></i>
                        <span>Retour</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="message message-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="message message-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-theater-masks"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Spectacles Totaux</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-number"><?php echo $stats['avec_reservations']; ?></div>
                <div class="stat-label">Avec Réservations</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <div class="stat-number"><?php echo $stats['sans_reservations']; ?></div>
                <div class="stat-label">Sans Réservations</div>
            </div>
        </div>
        
        <!-- Tableau des Spectacles -->
        <div class="spectacles-table-container">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Liste des Spectacles</h3>
                <div class="table-info">
                    <i class="fas fa-info-circle"></i>
                    <?php echo count($spectacles); ?> spectacle<?php echo count($spectacles) > 1 ? 's' : ''; ?>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="spectacles-table">
                    <thead>
                        <tr>
                            <th>Spectacle</th>
                            <th>Description</th>
                            <th>Réservations</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($spectacles) > 0): ?>
                            <?php foreach($spectacles as $spectacle): ?>
                            <tr>
                                <td>
                                    <div class="spectacle-cell">
                                        <div class="spectacle-icon">
                                            <i class="fas fa-mask"></i>
                                        </div>
                                        <div class="spectacle-info">
                                            <h4><?php echo htmlspecialchars($spectacle['nomspc']); ?></h4>
                                            <div class="spectacle-id">
                                                ID: #<?php echo $spectacle['idspc']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p style="color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                        <?php echo !empty($spectacle['description']) ? htmlspecialchars($spectacle['description']) : 'Aucune description'; ?>
                                    </p>
                                </td>
                                <td>
                                    <div class="reservation-badge <?php echo $spectacle['nb_reservations'] > 0 ? 'has-reservations' : 'no-reservations'; ?>">
                                        <i class="fas fa-ticket-alt"></i>
                                        <?php echo $spectacle['nb_reservations']; ?> réservation<?php echo $spectacle['nb_reservations'] > 1 ? 's' : ''; ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <button class="btn-action btn-edit" onclick="openEditModal(
                                            <?php echo $spectacle['idspc']; ?>,
                                            '<?php echo addslashes($spectacle['nomspc']); ?>',
                                            '<?php echo addslashes($spectacle['description'] ?? ''); ?>'
                                        )">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="confirmDelete(
                                            <?php echo $spectacle['idspc']; ?>,
                                            '<?php echo addslashes($spectacle['nomspc']); ?>',
                                            <?php echo $spectacle['nb_reservations']; ?>
                                        )">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 60px 20px;">
                                    <div style="color: rgba(255,255,255,0.5);">
                                        <i class="fas fa-theater-masks" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.3;"></i>
                                        <h3 style="color: rgba(255,255,255,0.5); margin-bottom: 15px;">Aucun spectacle</h3>
                                        <p style="color: rgba(255,255,255,0.3); margin-bottom: 25px;">
                                            Commencez par ajouter votre premier spectacle
                                        </p>
                                        <button class="btn-premium btn-warning-premium" onclick="openAddModal()">
                                            <i class="fas fa-plus-circle"></i>
                                            <span>Ajouter un spectacle</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal Ajout/Modification -->
    <div id="spectacleModal" class="modal-overlay" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <form id="spectacleForm" method="POST">
                <input type="hidden" id="action" name="action" value="add">
                <input type="hidden" id="spectacleId" name="id" value="">
                
                <div class="modal-header">
                    <h2 id="modalTitle"><i class="fas fa-plus-circle"></i> Nouveau Spectacle</h2>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-theater-masks"></i>
                        Nom du spectacle *
                    </label>
                    <input type="text" id="spectacleName" name="nom" class="form-input" required 
                           placeholder="Ex: Concert Rock, Pièce de théâtre...">
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        Description
                    </label>
                    <textarea id="spectacleDescription" name="description" class="form-textarea" 
                              placeholder="Description détaillée du spectacle..."></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-premium" style="background: rgba(255,255,255,0.1); color: white;" 
                            onclick="closeModal(event)">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn-premium btn-warning-premium">
                        <i class="fas fa-save"></i>
                        <span id="modalButtonText">Ajouter le spectacle</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="admin_script.js"></script>
    <script>
        // Initialisation des animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animation des cartes statistiques
            const statCards = document.querySelectorAll('.stat-card');
            statCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(40px) scale(0.9)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0) scale(1)';
                    card.style.animation = `float 6s ease-in-out infinite ${index * 0.2}s`;
                }, 300 + (index * 200));
            });
            
            // Animation des lignes du tableau
            const rows = document.querySelectorAll('.spectacles-table tbody tr');
            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-50px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, 500 + (index * 50));
            });
        });
        
        // Fonctions modales
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Nouveau Spectacle';
            document.getElementById('modalButtonText').textContent = 'Ajouter le spectacle';
            document.getElementById('action').value = 'add';
            document.getElementById('spectacleId').value = '';
            document.getElementById('spectacleName').value = '';
            document.getElementById('spectacleDescription').value = '';
            
            document.getElementById('spectacleModal').style.display = 'flex';
        }
        
        function openEditModal(id, name, description) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Modifier Spectacle';
            document.getElementById('modalButtonText').textContent = 'Modifier le spectacle';
            document.getElementById('action').value = 'edit';
            document.getElementById('spectacleId').value = id;
            document.getElementById('spectacleName').value = name;
            document.getElementById('spectacleDescription').value = description;
            
            document.getElementById('spectacleModal').style.display = 'flex';
        }
        
        function confirmDelete(id, name, reservations) {
            let message = `Êtes-vous sûr de vouloir supprimer le spectacle "${name}" ?`;
            
            if (reservations > 0) {
                message += `\n\n⚠️ Attention : ${reservations} réservation${reservations > 1 ? 's sont' : ' est'} associée${reservations > 1 ? 's' : ''} à ce spectacle.`;
                if (!confirm(message + '\n\nCette action est irréversible.')) {
                    return;
                }
            } else {
                if (!confirm(message + '\n\nCette action est irréversible.')) {
                    return;
                }
            }
            
            // Créer un formulaire de suppression
            const form = document.createElement('form');
            form.method = 'POST';
            form.style.display = 'none';
            
            const actionInput = document.createElement('input');
            actionInput.type = 'hidden';
            actionInput.name = 'action';
            actionInput.value = 'delete';
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'id';
            idInput.value = id;
            
            form.appendChild(actionInput);
            form.appendChild(idInput);
            document.body.appendChild(form);
            
            // Soumettre le formulaire
            if (confirm('Confirmez-vous la suppression définitive ?')) {
                form.submit();
            }
        }
        
        function closeModal(event) {
            event.preventDefault();
            const modal = document.getElementById('spectacleModal');
            if (modal) {
                modal.style.animation = 'modalSlideIn 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55) reverse';
                setTimeout(() => {
                    modal.style.display = 'none';
                    modal.style.animation = '';
                }, 300);
            }
        }
        
        // Gestion du formulaire
        document.getElementById('spectacleForm').addEventListener('submit', function(e) {
            const name = document.getElementById('spectacleName').value.trim();
            if (!name) {
                e.preventDefault();
                alert('Le nom du spectacle est obligatoire');
                return;
            }
            
            // Animation de soumission
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> En cours...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });
    </script>
</body>
</html>