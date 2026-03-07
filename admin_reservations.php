<?php
/**
 * Fichier : admin_reservations.php (VERSION CORRIGÉE)
 */

// Vérifier admin
session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_logged'] !== true) {
    header("Location: connexion.php");
    exit();
}

require_once 'config.php';

// Récupérer toutes les réservations AVEC TOUTES LES COLONNES
$sql = "SELECT 
            r.id_reservation, 
            r.date_reservation,
            r.idspt,
            r.idspc, 
            r.nums,
            s.nomsp, 
            s.mail,
            sp.nomspc,
            sa.noms as nom_salle
        FROM reservation r
        LEFT JOIN spectateur s ON r.idspt = s.idspt
        LEFT JOIN spectacle sp ON r.idspc = sp.idspc
        LEFT JOIN salle sa ON r.nums = sa.nums
        ORDER BY r.date_reservation DESC";
        
$result = mysqli_query($connexion, $sql);

if (!$result) {
    // Afficher l'erreur SQL pour debug
    die("Erreur SQL: " . mysqli_error($connexion));
}

$reservations = [];
if (mysqli_num_rows($result) > 0) {
    $reservations = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// DEBUG : Afficher le nombre de réservations
error_log("Nombre de réservations trouvées: " . count($reservations));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Réservations - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <style>
        /* Styles spécifiques pour la page réservations */
        .reservations-container {
            margin-left: 280px;
            padding: 30px;
        }
        
        .page-title {
            background: linear-gradient(135deg, rgba(41, 98, 255, 0.1), rgba(0, 200, 83, 0.1));
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-title h1 {
            font-size: 2rem;
            background: linear-gradient(135deg, #fff, #e8eaf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .stats-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            flex: 1;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
        }
        
        .summary-card h3 {
            font-size: 2rem;
            color: #2962ff;
            margin-bottom: 10px;
        }
        
        .summary-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        .filters-bar {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }
        
        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        .filter-select, .filter-input {
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            min-width: 200px;
        }
        
        .filter-select:focus, .filter-input:focus {
            outline: none;
            border-color: #2962ff;
        }
        
        .reservations-table-wrapper {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .reservation-row {
            transition: all 0.3s ease;
        }
        
        .reservation-row:hover {
            background: rgba(41, 98, 255, 0.05) !important;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255, 255, 255, 0.5);
        }
        
        .no-data i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
        }
        
        .btn-view:hover {
            background: #2962ff;
            color: white;
        }
        
        .btn-delete:hover {
            background: #d50000;
            color: white;
        }
        
        .reservation-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .badge-confirmed {
            background: rgba(0, 200, 83, 0.1);
            color: #00c853;
            border: 1px solid rgba(0, 200, 83, 0.3);
        }
        
        .badge-pending {
            background: rgba(255, 171, 0, 0.1);
            color: #ffab00;
            border: 1px solid rgba(255, 171, 0, 0.3);
        }
    </style>
</head>
<body>
    <!-- Inclure la sidebar -->
    <?php 
    $sidebar_file = 'admin_sidebar_final.php';
    if (file_exists($sidebar_file)) {
        include $sidebar_file;
    } else {
        echo '<!-- Sidebar non trouvée -->';
    }
    ?>
    
    <div class="reservations-container">
        <!-- Header de la page -->
        <div class="page-title">
            <h1><i class="fas fa-ticket-alt"></i> Gestion des Réservations</h1>
            <div style="display: flex; gap: 15px; align-items: center;">
                <span style="background: rgba(0, 200, 83, 0.1); color: #00c853; padding: 8px 15px; border-radius: 20px; font-weight: 600;">
                    <i class="fas fa-database"></i> <?php echo count($reservations); ?> réservations
                </span>
                <a href="admin_dashboard_final.php" class="btn-action" style="background: #2962ff; color: white; padding: 10px 20px;">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
        </div>
        
        <!-- Résumé des stats -->
        <div class="stats-summary">
            <div class="summary-card">
                <h3><?php echo count($reservations); ?></h3>
                <p>Total Réservations</p>
            </div>
            <div class="summary-card">
                <h3><?php 
                    $today = date('Y-m-d');
                    $sql_today = "SELECT COUNT(*) as count FROM reservation WHERE DATE(date_reservation) = '$today'";
                    $result_today = mysqli_query($connexion, $sql_today);
                    $today_count = mysqli_fetch_assoc($result_today)['count'];
                    echo $today_count;
                ?></h3>
                <p>Aujourd'hui</p>
            </div>
            <div class="summary-card">
                <h3><?php 
                    // Compter les réservations des 7 derniers jours
                    $week_ago = date('Y-m-d', strtotime('-7 days'));
                    $sql_week = "SELECT COUNT(*) as count FROM reservation WHERE DATE(date_reservation) >= '$week_ago'";
                    $result_week = mysqli_query($connexion, $sql_week);
                    $week_count = mysqli_fetch_assoc($result_week)['count'];
                    echo $week_count;
                ?></h3>
                <p>7 derniers jours</p>
            </div>
        </div>
        
        <!-- Barre de filtres -->
        <div class="filters-bar">
            <div class="filter-group">
                <span class="filter-label"><i class="fas fa-search"></i> Recherche:</span>
                <input type="text" id="searchInput" class="filter-input" placeholder="Client, spectacle, salle...">
            </div>
            
            <div class="filter-group">
                <span class="filter-label"><i class="fas fa-calendar"></i> Date:</span>
                <select id="dateFilter" class="filter-select">
                    <option value="">Toutes les dates</option>
                    <option value="today">Aujourd'hui</option>
                    <option value="week">Cette semaine</option>
                    <option value="month">Ce mois</option>
                </select>
            </div>
            
            <div class="filter-group">
                <span class="filter-label"><i class="fas fa-theater-masks"></i> Spectacle:</span>
                <select id="spectacleFilter" class="filter-select">
                    <option value="">Tous les spectacles</option>
                    <?php
                    $sql_spectacles = "SELECT idspc, nomspc FROM spectacle";
                    $result_spectacles = mysqli_query($connexion, $sql_spectacles);
                    while($spectacle = mysqli_fetch_assoc($result_spectacles)) {
                        echo "<option value='{$spectacle['idspc']}'>{$spectacle['nomspc']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button onclick="resetFilters()" class="btn-action" style="background: rgba(255,255,255,0.1); padding: 10px 20px;">
                <i class="fas fa-redo"></i> Réinitialiser
            </button>
        </div>
        
        <!-- Tableau des réservations -->
        <div class="reservations-table-wrapper">
            <div class="table-responsive">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: linear-gradient(135deg, rgba(41, 98, 255, 0.2), rgba(0, 200, 83, 0.2));">
                            <th style="padding: 20px; text-align: left; color: white;">ID Réservation</th>
                            <th style="padding: 20px; text-align: left; color: white;">Client</th>
                            <th style="padding: 20px; text-align: left; color: white;">Spectacle</th>
                            <th style="padding: 20px; text-align: left; color: white;">Salle</th>
                            <th style="padding: 20px; text-align: left; color: white;">Date & Heure</th>
                            <th style="padding: 20px; text-align: left; color: white;">Statut</th>
                            <th style="padding: 20px; text-align: left; color: white;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="reservationsTable">
                        <?php if (count($reservations) > 0): ?>
                            <?php foreach($reservations as $index => $reservation): ?>
                            <tr class="reservation-row" style="border-bottom: 1px solid rgba(255,255,255,0.05); background: <?php echo $index % 2 == 0 ? 'rgba(255,255,255,0.02)' : 'transparent'; ?>;">
                                <td style="padding: 20px;">
                                    <strong style="color: #2962ff; font-size: 1.1rem;">
                                        #<?php echo str_pad($reservation['id_reservation'], 6, '0', STR_PAD_LEFT); ?>
                                    </strong>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #2962ff, #304ffe); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                            <?php echo strtoupper(substr($reservation['nomsp'] ?? '?', 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; color: white;">
                                                <?php echo htmlspecialchars($reservation['nomsp'] ?? 'Client inconnu'); ?>
                                            </div>
                                            <div style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">
                                                <?php echo htmlspecialchars($reservation['mail'] ?? 'N/A'); ?>
                                            </div>
                                            <div style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">
                                                ID: #<?php echo $reservation['idspt'] ?? '?'; ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-weight: 600; color: white; margin-bottom: 5px;">
                                        <i class="fas fa-theater-masks" style="margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($reservation['nomspc'] ?? 'Spectacle inconnu'); ?>
                                    </div>
                                    <div style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">
                                        ID: #<?php echo $reservation['idspc'] ?? '?'; ?>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-weight: 600; color: white;">
                                        <i class="fas fa-map-marker-alt" style="margin-right: 8px;"></i>
                                        <?php echo htmlspecialchars($reservation['nom_salle'] ?? 'Salle inconnue'); ?>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-weight: 600; color: white;">
                                        <?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?>
                                    </div>
                                    <div style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">
                                        <?php echo date('H:i', strtotime($reservation['date_reservation'])); ?>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    <span class="reservation-badge badge-confirmed">
                                        <i class="fas fa-check-circle"></i> Confirmée
                                    </span>
                                </td>
                                <td style="padding: 20px;">
                                    <div class="action-buttons">
                                        <button class="btn-action btn-view" onclick="viewReservation(<?php echo $reservation['id_reservation']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn-action btn-delete" onclick="deleteReservation(<?php echo $reservation['id_reservation']; ?>, '<?php echo addslashes($reservation['nomsp'] ?? 'cette réservation'); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="padding: 60px 20px; text-align: center;">
                                    <div class="no-data">
                                        <i class="fas fa-calendar-times"></i>
                                        <h3 style="color: rgba(255,255,255,0.5); margin: 20px 0 10px 0;">Aucune réservation trouvée</h3>
                                        <p style="color: rgba(255,255,255,0.3);">Aucun client n'a encore effectué de réservation</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Pagination -->
        <div style="display: flex; justify-content: center; margin-top: 30px; gap: 10px;">
            <button class="btn-action" style="padding: 10px 20px;">
                <i class="fas fa-chevron-left"></i> Précédent
            </button>
            <span style="padding: 10px 20px; color: rgba(255,255,255,0.7);">
                Page 1 sur 1
            </span>
            <button class="btn-action" style="padding: 10px 20px;">
                Suivant <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <script src="admin_script.js"></script>
    <script>
        // Filtrage en temps réel
        document.getElementById('searchInput').addEventListener('input', function(e) {
            filterReservations();
        });
        
        document.getElementById('dateFilter').addEventListener('change', filterReservations);
        document.getElementById('spectacleFilter').addEventListener('change', filterReservations);
        
        function filterReservations() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const dateFilter = document.getElementById('dateFilter').value;
            const spectacleFilter = document.getElementById('spectacleFilter').value;
            const rows = document.querySelectorAll('.reservation-row');
            
            rows.forEach(row => {
                const clientText = row.cells[1].textContent.toLowerCase();
                const spectacleText = row.cells[2].textContent.toLowerCase();
                const dateText = row.cells[4].textContent;
                
                let show = true;
                
                // Filtre recherche
                if (searchTerm && !clientText.includes(searchTerm) && !spectacleText.includes(searchTerm)) {
                    show = false;
                }
                
                // Filtre spectacle
                if (spectacleFilter && !row.cells[2].textContent.includes(spectacleFilter)) {
                    // Vérifier l'ID du spectacle
                    const spectacleId = row.cells[2].querySelector('div:nth-child(2)')?.textContent.replace('ID: #', '');
                    if (spectacleId !== spectacleFilter) {
                        show = false;
                    }
                }
                
                row.style.display = show ? '' : 'none';
            });
        }
        
        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('dateFilter').value = '';
            document.getElementById('spectacleFilter').value = '';
            
            const rows = document.querySelectorAll('.reservation-row');
            rows.forEach(row => row.style.display = '');
            
            showNotification('Filtres réinitialisés', 'success');
        }
        
        function viewReservation(id) {
            alert(`Détails de la réservation #${id}\nFonctionnalité en développement`);
        }
        
        function deleteReservation(id, clientName) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la réservation #${id} de ${clientName} ?\nCette action est irréversible.`)) {
                // Envoyer la requête AJAX
                fetch(`admin_delete_reservation.php?id=${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Réservation supprimée avec succès', 'success');
                        // Recharger la page après 1 seconde
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification('Erreur: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('Erreur réseau: ' + error, 'error');
                });
            }
        }
        
        // Animation d'entrée des lignes
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('.reservation-row');
            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-50px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, 100 + (index * 50));
            });
            
            // Notification de chargement
            setTimeout(() => {
                showNotification('Liste des réservations chargée', 'success');
            }, 1000);
        });
    </script>
</body>
</html>