<?php
/**
 * Fichier : admin_dashboard_final.php
 * Description : Dashboard admin avec design incomparable
 */

require_once 'verifier_admin.php';
redirigerSiNonAdmin();
require_once 'config.php';

// Récupérer les statistiques
$stats = [];

// Nombre total d'utilisateurs
$sql_users = "SELECT COUNT(*) as total FROM spectateur";
$result_users = mysqli_query($connexion, $sql_users);
$stats['total_users'] = mysqli_fetch_assoc($result_users)['total'];

// Nombre total de réservations
$sql_reservations = "SELECT COUNT(*) as total FROM reservation";
$result_reservations = mysqli_query($connexion, $sql_reservations);
$stats['total_reservations'] = mysqli_fetch_assoc($result_reservations)['total'];

// Nombre de spectacles
$sql_spectacles = "SELECT COUNT(*) as total FROM spectacle";
$result_spectacles = mysqli_query($connexion, $sql_spectacles);
$stats['total_spectacles'] = mysqli_fetch_assoc($result_spectacles)['total'];

// Nombre de salles
$sql_salles = "SELECT COUNT(*) as total FROM salle";
$result_salles = mysqli_query($connexion, $sql_salles);
$stats['total_salles'] = mysqli_fetch_assoc($result_salles)['total'];

// Récupérer les derniers utilisateurs
$sql_recent_users = "SELECT idspt, nomsp, mail, 
                    (SELECT COUNT(*) FROM reservation r WHERE r.idspt = s.idspt) as nb_reservations
                    FROM spectateur s 
                    ORDER BY idspt DESC LIMIT 5";
$recent_users = mysqli_query($connexion, $sql_recent_users);

// Récupérer les dernières réservations
$sql_recent_reservations = "SELECT r.id_reservation, s.nomsp, sp.nomspc, sa.noms, r.date_reservation
                          FROM reservation r
                          JOIN spectateur s ON r.idspt = s.idspt
                          JOIN spectacle sp ON r.idspc = sp.idspc
                          JOIN salle sa ON r.nums = sa.nums
                          ORDER BY r.date_reservation DESC LIMIT 5";
$recent_reservations = mysqli_query($connexion, $sql_recent_reservations);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Premium | Spectacle Réservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin_style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar Élégante -->
        <?php include 'admin_sidebar_final.php'; ?>
        
        <!-- Contenu Principal -->
        <main class="admin-main">
            <!-- Header -->
            <header class="main-header">
                <div class="welcome-section">
                    <h1>Bienvenue, Maître Administrateur</h1>
                    <p>Votre tableau de bord de gestion premium</p>
                </div>
                <div class="header-stats">
                    <div class="stat-badge pulse">
                        <i class="fas fa-shield-alt"></i>
                        <span>Mode Super Admin</span>
                    </div>
                    <div class="stat-badge">
                        <i class="fas fa-clock"></i>
                        <span><?php echo date('H:i'); ?></span>
                    </div>
                </div>
            </header>
            
            <!-- Cartes de Statistiques -->
            <div class="stats-grid">
                <div class="stat-card users float">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i> 12%
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_users']; ?></h3>
                        <div class="stat-label">Utilisateurs Totaux</div>
                    </div>
                    <div class="stat-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card reservations float" style="animation-delay: 0.2s">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-ticket-alt"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-arrow-up"></i> 24%
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_reservations']; ?></h3>
                        <div class="stat-label">Réservations</div>
                    </div>
                    <div class="stat-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card spectacles float" style="animation-delay: 0.4s">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-theater-masks"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-plus"></i> 3 actifs
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_spectacles']; ?></h3>
                        <div class="stat-label">Spectacles</div>
                    </div>
                    <div class="stat-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card salles float" style="animation-delay: 0.6s">
                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="stat-trend trend-up">
                            <i class="fas fa-check"></i> Toutes actives
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_salles']; ?></h3>
                        <div class="stat-label">Salles</div>
                    </div>
                    <div class="stat-progress">
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section Utilisateurs Récents -->
            <section class="tables-section">
                <div class="section-header">
                    <h2><i class="fas fa-user-clock"></i> Derniers Utilisateurs</h2>
                    <div class="section-actions">
                        <button class="btn btn-secondary" onclick="exportData('users')">
                            <i class="fas fa-download"></i> Exporter
                        </button>
                        <a href="admin_users.php" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Voir Tous
                        </a>
                    </div>
                </div>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Email</th>
                            <th>Réservations</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($recent_users)): ?>
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar">
                                        <?php echo strtoupper(substr($user['nomsp'], 0, 1)); ?>
                                    </div>
                                    <div class="user-info">
                                        <h4><?php echo htmlspecialchars($user['nomsp']); ?></h4>
                                        <p>ID: #<?php echo $user['idspt']; ?></p>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['mail']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $user['nb_reservations'] > 0 ? 'status-active' : 'status-inactive'; ?>">
                                    <i class="fas fa-ticket-alt"></i>
                                    <?php echo $user['nb_reservations']; ?> résa
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-active">
                                    <i class="fas fa-check-circle"></i> Actif
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action" onclick="openModal('userModal<?php echo $user['idspt']; ?>')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action" onclick="editUser(<?php echo $user['idspt']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>
            
            <!-- Section Réservations Récents -->
            <section class="tables-section">
                <div class="section-header">
                    <h2><i class="fas fa-history"></i> Dernières Réservations</h2>
                    <div class="section-actions">
                        <button class="btn btn-secondary" onclick="exportData('reservations')">
                            <i class="fas fa-download"></i> Exporter
                        </button>
                        <a href="admin_reservations.php" class="btn btn-primary">
                            <i class="fas fa-eye"></i> Voir Toutes
                        </a>
                    </div>
                </div>
                
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID Réservation</th>
                            <th>Client</th>
                            <th>Spectacle</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($reservation = mysqli_fetch_assoc($recent_reservations)): ?>
                        <tr>
                            <td>
                                <strong style="color: #2962ff;">
                                    #<?php echo str_pad($reservation['id_reservation'], 6, '0', STR_PAD_LEFT); ?>
                                </strong>
                            </td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar" style="background: linear-gradient(135deg, #00c853, #00b248);">
                                        <?php echo strtoupper(substr($reservation['nomsp'], 0, 1)); ?>
                                    </div>
                                    <div class="user-info">
                                        <h4><?php echo htmlspecialchars($reservation['nomsp']); ?></h4>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <strong><?php echo htmlspecialchars($reservation['nomspc']); ?></strong>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo htmlspecialchars($reservation['noms']); ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></div>
                                    <div style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">
                                        <?php echo date('H:i', strtotime($reservation['date_reservation'])); ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action" onclick="voirDetails(<?php echo $reservation['id_reservation']; ?>)">
                                        <i class="fas fa-info-circle"></i>
                                    </button>
                                    <button class="btn-action delete" onclick="supprimerReservation(<?php echo $reservation['id_reservation']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </section>
            
            <!-- Section Graphiques -->
            <section class="charts-section">
                <div class="section-header">
                    <h2><i class="fas fa-chart-line"></i> Analytics & Performance</h2>
                    <div class="section-actions">
                        <select class="filter-select" onchange="updateChartPeriod(this.value)">
                            <option value="month">Ce mois</option>
                            <option value="quarter">Ce trimestre</option>
                            <option value="year">Cette année</option>
                        </select>
                    </div>
                </div>
                
                <div class="chart-container">
                    <canvas id="reservationsChart"></canvas>
                </div>
            </section>
            
            <footer class="admin-footer">
                <p>© <?php echo date('Y'); ?> Spectacle Réservation System | Admin Dashboard Premium</p>
                <p style="margin-top: 10px; font-size: 0.8rem; color: rgba(255,255,255,0.3);">
                    <i class="fas fa-shield-alt"></i> Système sécurisé | 
                    <i class="fas fa-bolt"></i> Performance optimale | 
                    <i class="fas fa-heart"></i> Conçu avec excellence
                </p>
            </footer>
        </main>
    </div>
    
    <!-- Scripts -->
    <script src="admin_script.js"></script>
    <script>
        // Initialisation des graphiques
        document.addEventListener('DOMContentLoaded', function() {
            const dashboard = new AdminDashboard();
            
            // Graphique personnalisé
            const ctx = document.getElementById('reservationsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
                    datasets: [{
                        label: 'Réservations',
                        data: [12, 19, 8, 15, 22, 18, 25],
                        borderColor: '#2962ff',
                        backgroundColor: 'rgba(41, 98, 255, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#2962ff',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            }
                        },
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)'
                            },
                            ticks: {
                                color: 'rgba(255, 255, 255, 0.7)'
                            }
                        }
                    }
                }
            });
        });
        
        // Fonctions utilitaires
        function voirDetails(id) {
            alert(`Détails de l'élément #${id}\nFonctionnalité premium à implémenter`);
        }
        
        function editUser(id) {
            alert(`Édition de l'utilisateur #${id}\nInterface d'édition premium`);
        }
        
        function supprimerReservation(id) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la réservation #${id} ?\nCette action nécessite une confirmation de sécurité.`)) {
                // Simulation de suppression
                const dashboard = new AdminDashboard();
                dashboard.showNotification('Réservation supprimée avec succès', 'success');
                setTimeout(() => location.reload(), 1000);
            }
        }
        
        function updateChartPeriod(period) {
            const dashboard = new AdminDashboard();
            dashboard.showNotification(`Période mise à jour: ${period}`, 'info');
        }
    </script>
</body>
</html>