<?php
/**
 * Fichier : admin_dashboard.php
 * Description : Tableau de bord administrateur
 * Accès : Uniquement avec les identifiants admin
 */

// Vérifier que l'utilisateur est bien admin
require_once 'verifier_admin.php';
redirigerSiNonAdmin();

// Inclure la configuration BDD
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Spectacle Réservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Même style que accueil.php mais avec couleurs admin */
        :root {
            --admin-primary: #1a237e;
            --admin-secondary: #283593;
            --admin-accent: #3949ab;
            --admin-success: #4caf50;
            --admin-info: #2196f3;
            --admin-warning: #ff9800;
            --admin-danger: #f44336;
            --admin-light: #e8eaf6;
            --admin-dark: #0d1b2a;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --radius: 12px;
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-secondary) 100%);
            color: white;
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }
        
        .admin-container {
            max-width: 1200px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin: 0 auto;
            overflow: hidden;
            color: var(--admin-dark);
        }
        
        .admin-header {
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-secondary) 100%);
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
            border-bottom: 4px solid var(--admin-accent);
        }
        
        .admin-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .admin-header p {
            opacity: 0.9;
            font-size: 1rem;
        }
        
        .admin-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--admin-accent);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .admin-content {
            padding: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }
        
        .stat-card {
            background: white;
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: var(--transition);
            border-top: 4px solid;
            text-align: center;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .stat-card.users {
            border-color: var(--admin-info);
        }
        
        .stat-card.reservations {
            border-color: var(--admin-success);
        }
        
        .stat-card.spectacles {
            border-color: var(--admin-warning);
        }
        
        .stat-card.salles {
            border-color: var(--admin-accent);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: inline-block;
            width: 70px;
            height: 70px;
            line-height: 70px;
            background: var(--admin-light);
            border-radius: 50%;
            color: inherit;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
            color: var(--admin-dark);
        }
        
        .stat-label {
            color: #666;
            font-size: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .admin-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            padding: 0 30px 30px 30px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
        }
        
        .btn-admin {
            background: linear-gradient(135deg, var(--admin-accent) 0%, #303f9f 100%);
            color: white;
        }
        
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(57, 73, 171, 0.3);
        }
        
        .btn-users {
            background: linear-gradient(135deg, var(--admin-info) 0%, #64b5f6 100%);
            color: white;
        }
        
        .btn-reservations {
            background: linear-gradient(135deg, var(--admin-success) 0%, #66bb6a 100%);
            color: white;
        }
        
        .btn-back {
            background: linear-gradient(135deg, #666 0%, #999 100%);
            color: white;
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 102, 102, 0.3);
        }
        
        .admin-info {
            background: var(--admin-light);
            border-radius: var(--radius);
            padding: 20px;
            margin: 0 30px 30px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .admin-details {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--admin-accent) 0%, var(--admin-secondary) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }
        
        @media (max-width: 768px) {
            .admin-content {
                grid-template-columns: 1fr;
            }
            
            .admin-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
            
            .admin-info {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-shield-alt"></i> Tableau de Bord Administrateur</h1>
            <p>Gestion complète du système de réservation</p>
            <div class="admin-badge">
                <i class="fas fa-user-shield"></i> Super Admin
            </div>
        </div>
        
        <div class="admin-info">
            <div class="admin-details">
                <div class="admin-avatar">
                    <i class="fas fa-user-cog"></i>
                </div>
                <div>
                    <h3 style="color: var(--admin-primary); margin-bottom: 5px;">
                        <?php echo htmlspecialchars($_SESSION['admin_name']); ?>
                    </h3>
                    <p style="color: #666;">
                        <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($_SESSION['admin_email']); ?>
                    </p>
                </div>
            </div>
            <div style="text-align: right;">
                <p style="color: #666; font-size: 0.9rem;">
                    <i class="fas fa-clock"></i> Connecté depuis <?php echo date('H:i'); ?>
                </p>
            </div>
        </div>
        
        <div class="admin-content">
            <!-- Carte Utilisateurs -->
            <div class="stat-card users">
                <div class="stat-icon" style="color: var(--admin-info);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Utilisateurs Inscrits</div>
            </div>
            
            <!-- Carte Réservations -->
            <div class="stat-card reservations">
                <div class="stat-icon" style="color: var(--admin-success);">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_reservations']; ?></div>
                <div class="stat-label">Réservations</div>
            </div>
            
            <!-- Carte Spectacles -->
            <div class="stat-card spectacles">
                <div class="stat-icon" style="color: var(--admin-warning);">
                    <i class="fas fa-theater-masks"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_spectacles']; ?></div>
                <div class="stat-label">Spectacles</div>
            </div>
            
            <!-- Carte Salles -->
            <div class="stat-card salles">
                <div class="stat-icon" style="color: var(--admin-accent);">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="stat-number"><?php echo $stats['total_salles']; ?></div>
                <div class="stat-label">Salles</div>
            </div>
        </div>
        
        <div class="admin-actions">
            <a href="admin_users.php" class="btn btn-users">
                <i class="fas fa-users-cog"></i> Gérer les Utilisateurs
            </a>
            <a href="admin_reservations.php" class="btn btn-reservations">
                <i class="fas fa-tasks"></i> Voir toutes les Réservations
            </a>
            <a href="admin_spectacles.php" class="btn btn-admin">
                <i class="fas fa-plus-circle"></i> Ajouter un Spectacle
            </a>
            <a href="accueil.php" class="btn btn-back">
                <i class="fas fa-eye"></i> Voir le Site Public
            </a>
            <a href="deconnexion.php" class="btn" style="background: var(--admin-danger); color: white;">
                <i class="fas fa-sign-out-alt"></i> Déconnexion Admin
            </a>
        </div>
    </div>
    
    <script>
        // Animation des cartes
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
            
            // Rafraîchissement automatique des stats toutes les 30 secondes
            setInterval(() => {
                const numbers = document.querySelectorAll('.stat-number');
                numbers.forEach(number => {
                    number.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        number.style.transform = 'scale(1)';
                    }, 300);
                });
            }, 30000);
        });
        
        // Confirmation avant certaines actions
        function confirmerAction(action) {
            return confirm(`Êtes-vous sûr de vouloir ${action} ?`);
        }
    </script>
</body>
</html>