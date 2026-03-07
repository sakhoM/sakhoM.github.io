<?php
/**
 * Fichier : admin_salles.php
 * Description : Gestion complète des salles (CRUD)
 */

session_start();
require_once 'config.php';

// Vérifier admin
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_logged'] !== true) {
    header("Location: connexion.php");
    exit();
}

// Vérifier la structure de la table salle
$structure_query = "DESCRIBE salle";
$structure_result = mysqli_query($connexion, $structure_query);
$has_capacite = false;

if ($structure_result) {
    while ($col = mysqli_fetch_assoc($structure_result)) {
        if ($col['Field'] == 'capacite') {
            $has_capacite = true;
            break;
        }
    }
}

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ajouter une salle
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $nom = mysqli_real_escape_string($connexion, trim($_POST['nom']));
        $description = mysqli_real_escape_string($connexion, trim($_POST['description'] ?? ''));
        
        if (!empty($nom)) {
            if ($has_capacite) {
                $capacite = isset($_POST['capacite']) ? intval($_POST['capacite']) : 100;
                $sql = "INSERT INTO salle (noms, capacite, description) VALUES ('$nom', $capacite, '$description')";
            } else {
                $sql = "INSERT INTO salle (noms, description) VALUES ('$nom', '$description')";
            }
            
            if (mysqli_query($connexion, $sql)) {
                $_SESSION['success'] = "Salle ajoutée avec succès";
            } else {
                $_SESSION['error'] = "Erreur lors de l'ajout : " . mysqli_error($connexion);
            }
        } else {
            $_SESSION['error'] = "Le nom de la salle est obligatoire";
        }
    }
    
    // Modifier une salle
    if (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $id = intval($_POST['id']);
        $nom = mysqli_real_escape_string($connexion, trim($_POST['nom']));
        $description = mysqli_real_escape_string($connexion, trim($_POST['description'] ?? ''));
        
        if ($has_capacite) {
            $capacite = isset($_POST['capacite']) ? intval($_POST['capacite']) : 100;
            $sql = "UPDATE salle SET noms = '$nom', capacite = $capacite, description = '$description' WHERE nums = $id";
        } else {
            $sql = "UPDATE salle SET noms = '$nom', description = '$description' WHERE nums = $id";
        }
        
        if (mysqli_query($connexion, $sql)) {
            $_SESSION['success'] = "Salle modifiée avec succès";
        } else {
            $_SESSION['error'] = "Erreur lors de la modification : " . mysqli_error($connexion);
        }
    }
    
    // Supprimer une salle
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id = intval($_POST['id']);
        
        // Vérifier si la table seance existe
        $table_check = "SHOW TABLES LIKE 'seance'";
        $table_result = mysqli_query($connexion, $table_check);
        $seance_exists = mysqli_num_rows($table_result) > 0;
        
        $has_relations = false;
        if ($seance_exists) {
            // Vérifier si la colonne idsal existe dans seance
            $col_check = "SHOW COLUMNS FROM seance LIKE 'idsal'";
            $col_result = mysqli_query($connexion, $col_check);
            
            if (mysqli_num_rows($col_result) > 0) {
                $check_sql = "SELECT COUNT(*) as count FROM seance WHERE idsal = $id";
                $check_result = mysqli_query($connexion, $check_sql);
                if ($check_result) {
                    $check_data = mysqli_fetch_assoc($check_result);
                    $has_relations = $check_data['count'] > 0;
                }
            }
        }
        
        if ($has_relations) {
            $_SESSION['error'] = "Impossible de supprimer cette salle : des séances y sont associées";
        } else {
            $sql = "DELETE FROM salle WHERE nums = $id";
            if (mysqli_query($connexion, $sql)) {
                $_SESSION['success'] = "Salle supprimée avec succès";
            } else {
                $_SESSION['error'] = "Erreur lors de la suppression : " . mysqli_error($connexion);
            }
        }
    }
    
    header("Location: admin_salles.php");
    exit();
}

// Récupérer toutes les salles
if ($has_capacite) {
    $sql = "SELECT s.* FROM salle s ORDER BY s.noms";
} else {
    $sql = "SELECT s.nums, s.noms, s.description, 100 as capacite FROM salle s ORDER BY s.noms";
}

$result = mysqli_query($connexion, $sql);
$salles = [];
if ($result) {
    $salles = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Calculer les statistiques
$stats = [
    'total' => count($salles),
    'capacite_totale' => 0,
    'capacite_moyenne' => 0
];

foreach ($salles as $salle) {
    $stats['capacite_totale'] += $salle['capacite'];
}

$stats['capacite_moyenne'] = $stats['total'] > 0 ? round($stats['capacite_totale'] / $stats['total']) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Salles | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        .salles-container {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }
        
        /* Header */
        .salles-header {
            background: linear-gradient(135deg, 
                rgba(67, 97, 238, 0.15), 
                rgba(111, 66, 193, 0.15));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        
        .salles-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(67, 97, 238, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(111, 66, 193, 0.2) 0%, transparent 50%);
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
            background: linear-gradient(135deg, #4361ee, #6f42c1);
            color: white;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }
        
        .btn-warning-premium:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 40px rgba(67, 97, 238, 0.4);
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
            background: linear-gradient(90deg, #4361ee, #6f42c1);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #6f42c1;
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
        
        /* Tableau des salles */
        .salles-table-container {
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
                rgba(67, 97, 238, 0.1), 
                rgba(111, 66, 193, 0.1));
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
        
        .salles-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        
        .salles-table thead {
            background: rgba(13, 27, 42, 0.8);
        }
        
        .salles-table th {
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
        
        .salles-table td {
            padding: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.3s ease;
        }
        
        .salles-table tbody tr:hover {
            background: rgba(67, 97, 238, 0.05) !important;
            transform: scale(1.005);
        }
        
        /* Cellules salle */
        .salle-cell {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .salle-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4361ee, #6f42c1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
        }
        
        .salle-info h4 {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .salle-info p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            max-width: 300px;
        }
        
        .salle-id {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            font-family: 'Courier New', monospace;
        }
        
        /* Capacité */
        .capacite-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .capacite-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: white;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .capacite-bar {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .capacite-fill {
            height: 100%;
            background: linear-gradient(90deg, #4361ee, #6f42c1);
            border-radius: 4px;
            transition: width 1s ease;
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
            border-color: #4361ee;
            background: rgba(67, 97, 238, 0.05);
        }
        
        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .form-number {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-number:focus {
            outline: none;
            border-color: #4361ee;
            background: rgba(67, 97, 238, 0.05);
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
            .salles-container {
                margin-left: 0;
                padding: 20px;
            }
            
            .salles-table {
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
            
            .salle-cell {
                flex-direction: column;
                text-align: center;
                gap: 10px;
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
    <div class="salles-container">
        <!-- Header -->
        <div class="salles-header">
            <div class="header-content">
                <div class="header-title">
                    <h1><i class="fas fa-building"></i> Gestion des Salles</h1>
                    <p>Créez, modifiez et gérez toutes les salles disponibles</p>
                </div>
                <div>
                    <button class="btn-premium btn-warning-premium" onclick="openAddModal()">
                        <i class="fas fa-plus-circle"></i>
                        <span>Nouvelle Salle</span>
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
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Salles Totales</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $stats['capacite_totale']; ?></div>
                <div class="stat-label">Capacité Totale</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-number"><?php echo $stats['capacite_moyenne']; ?></div>
                <div class="stat-label">Capacité Moyenne</div>
            </div>
        </div>
        
        <!-- Tableau des Salles -->
        <div class="salles-table-container">
            <div class="table-header">
                <h3><i class="fas fa-list"></i> Liste des Salles</h3>
                <div class="table-info">
                    <i class="fas fa-info-circle"></i>
                    <?php echo count($salles); ?> salle<?php echo count($salles) > 1 ? 's' : ''; ?>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="salles-table">
                    <thead>
                        <tr>
                            <th>Salle</th>
                            <th>Capacité</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($salles) > 0): ?>
                            <?php foreach($salles as $salle): ?>
                            <tr>
                                <td>
                                    <div class="salle-cell">
                                        <div class="salle-icon">
                                            <i class="fas fa-door-closed"></i>
                                        </div>
                                        <div class="salle-info">
                                            <h4><?php echo htmlspecialchars($salle['noms']); ?></h4>
                                            <div class="salle-id">
                                                ID: #<?php echo $salle['nums']; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="capacite-container">
                                        <div class="capacite-value">
                                            <i class="fas fa-user-friends"></i>
                                            <?php echo $salle['capacite']; ?> places
                                        </div>
                                        <div class="capacite-bar">
                                            <?php 
                                            $pourcentage = min(100, ($salle['capacite'] / 500) * 100);
                                            ?>
                                            <div class="capacite-fill" style="width: <?php echo $pourcentage; ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p style="color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                        <?php echo !empty($salle['description']) ? htmlspecialchars($salle['description']) : 'Aucune description'; ?>
                                    </p>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <button class="btn-action btn-edit" onclick="openEditModal(
                                            <?php echo $salle['nums']; ?>,
                                            '<?php echo addslashes($salle['noms']); ?>',
                                            <?php echo $salle['capacite']; ?>,
                                            '<?php echo addslashes($salle['description'] ?? ''); ?>'
                                        )">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="confirmDelete(
                                            <?php echo $salle['nums']; ?>,
                                            '<?php echo addslashes($salle['noms']); ?>'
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
                                        <i class="fas fa-building" style="font-size: 4rem; margin-bottom: 20px; opacity: 0.3;"></i>
                                        <h3 style="color: rgba(255,255,255,0.5); margin-bottom: 15px;">Aucune salle</h3>
                                        <p style="color: rgba(255,255,255,0.3); margin-bottom: 25px;">
                                            Commencez par ajouter votre première salle
                                        </p>
                                        <button class="btn-premium btn-warning-premium" onclick="openAddModal()">
                                            <i class="fas fa-plus-circle"></i>
                                            <span>Ajouter une salle</span>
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
    <div id="salleModal" class="modal-overlay" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <form id="salleForm" method="POST">
                <input type="hidden" id="action" name="action" value="add">
                <input type="hidden" id="salleId" name="id" value="">
                
                <div class="modal-header">
                    <h2 id="modalTitle"><i class="fas fa-plus-circle"></i> Nouvelle Salle</h2>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-building"></i>
                        Nom de la salle *
                    </label>
                    <input type="text" id="salleName" name="nom" class="form-input" required 
                           placeholder="Ex: Salle principale, Amphithéâtre...">
                </div>
                
                <?php if ($has_capacite): ?>
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-users"></i>
                        Capacité (places) *
                    </label>
                    <input type="number" id="salleCapacite" name="capacite" class="form-number" 
                           min="1" max="10000" required placeholder="Ex: 150" value="100">
                </div>
                <?php else: ?>
                <input type="hidden" id="salleCapacite" name="capacite" value="100">
                <?php endif; ?>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i>
                        Description
                    </label>
                    <textarea id="salleDescription" name="description" class="form-textarea" 
                              placeholder="Description de la salle (équipements, particularités...)" 
                              rows="4"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn-premium" style="background: rgba(255,255,255,0.1); color: white;" 
                            onclick="closeModal(event)">
                        <i class="fas fa-times"></i>
                        Annuler
                    </button>
                    <button type="submit" class="btn-premium btn-warning-premium">
                        <i class="fas fa-save"></i>
                        <span id="modalButtonText">Ajouter la salle</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Scripts -->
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
                }, 300 + (index * 200));
            });
            
            // Animation des lignes du tableau
            const rows = document.querySelectorAll('.salles-table tbody tr');
            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-50px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, 500 + (index * 50));
            });
            
            // Animation des barres de capacité
            const capaciteBars = document.querySelectorAll('.capacite-fill');
            capaciteBars.forEach((bar, index) => {
                bar.style.width = '0';
                setTimeout(() => {
                    const width = bar.style.width;
                    bar.style.transition = 'width 1.5s ease-out';
                    bar.style.width = width;
                }, 800 + (index * 100));
            });
        });
        
        // Fonctions modales
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus-circle"></i> Nouvelle Salle';
            document.getElementById('modalButtonText').textContent = 'Ajouter la salle';
            document.getElementById('action').value = 'add';
            document.getElementById('salleId').value = '';
            document.getElementById('salleName').value = '';
            <?php if ($has_capacite): ?>
            document.getElementById('salleCapacite').value = '100';
            <?php endif; ?>
            document.getElementById('salleDescription').value = '';
            
            document.getElementById('salleModal').style.display = 'flex';
        }
        
        function openEditModal(id, name, capacite, description) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Modifier Salle';
            document.getElementById('modalButtonText').textContent = 'Modifier la salle';
            document.getElementById('action').value = 'edit';
            document.getElementById('salleId').value = id;
            document.getElementById('salleName').value = name;
            <?php if ($has_capacite): ?>
            document.getElementById('salleCapacite').value = capacite;
            <?php endif; ?>
            document.getElementById('salleDescription').value = description;
            
            document.getElementById('salleModal').style.display = 'flex';
        }
        
        function confirmDelete(id, name) {
            let message = `Êtes-vous sûr de vouloir supprimer la salle "${name}" ?\n\nCette action est irréversible.`;
            
            if (!confirm(message)) {
                return;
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
            const modal = document.getElementById('salleModal');
            if (modal) {
                modal.style.animation = 'modalSlideIn 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55) reverse';
                setTimeout(() => {
                    modal.style.display = 'none';
                    modal.style.animation = '';
                }, 300);
            }
        }
        
        // Gestion du formulaire
        document.getElementById('salleForm').addEventListener('submit', function(e) {
            const name = document.getElementById('salleName').value.trim();
            
            if (!name) {
                e.preventDefault();
                alert('Le nom de la salle est obligatoire');
                return;
            }
            
            <?php if ($has_capacite): ?>
            const capacite = document.getElementById('salleCapacite').value;
            
            if (!capacite || capacite <= 0) {
                e.preventDefault();
                alert('La capacité doit être supérieure à 0');
                return;
            }
            <?php endif; ?>
            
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