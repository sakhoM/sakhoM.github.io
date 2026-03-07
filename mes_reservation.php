<?php
/**
 * Fichier : mes_reservation.php
 * Description : Page simple pour voir ses réservations
 */

session_start();
require_once 'config.php';

// Vérifier connexion
if (!isset($_SESSION['idspt'])) {
    header("Location: connexion.php");
    exit();
}

// Récupérer les informations de l'utilisateur
$idspt = $_SESSION['idspt'];
$nom_utilisateur = $_SESSION['nomsp'] ?? 'Utilisateur';
$email_utilisateur = $_SESSION['mail'] ?? 'Non spécifié';

// Récupérer les réservations
$reservations = [];
$error_message = '';

try {
    // Requête simplifiée - seulement les colonnes existantes
    $sql = "SELECT r.*, s.nomspc, sal.noms
            FROM reservation r
            JOIN spectacle s ON r.idspc = s.idspc
            JOIN salle sal ON r.nums = sal.nums
            WHERE r.idspt = '$idspt' 
            ORDER BY r.date_reservation DESC";
    
    $result = mysqli_query($connexion, $sql);
    
    if (!$result) {
        // Afficher l'erreur SQL exacte
        $error_message = "Erreur SQL: " . mysqli_error($connexion);
    } else {
        // Récupérer toutes les réservations
        $reservations = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    
} catch (Exception $e) {
    $error_message = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #2ecc71;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --danger: #e74c3c;
            --success: #27ae60;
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
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        
        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent);
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        .content {
            padding: 30px;
        }
        
        /* Section informations utilisateur */
        .user-info-section {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            border-radius: var(--radius);
            padding: 25px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .user-info-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: var(--transition);
        }
        
        .user-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .user-info-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 15px;
            display: inline-block;
            width: 70px;
            height: 70px;
            line-height: 70px;
            background: linear-gradient(135deg, var(--light) 0%, #e8f4fc 100%);
            border-radius: 50%;
        }
        
        .user-info-label {
            font-size: 0.9rem;
            color: var(--dark);
            opacity: 0.7;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .user-info-value {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .reservation-count {
            background: var(--light);
            border-radius: var(--radius);
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: var(--dark);
            border-left: 4px solid var(--accent);
        }
        
        .reservation-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .reservation-card {
            background: white;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid #eaeaea;
        }
        
        .reservation-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .reservation-header {
            background: linear-gradient(135deg, var(--secondary) 0%, #5dade2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .reservation-title {
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .reservation-badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .reservation-body {
            padding: 25px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-card {
            background: var(--light);
            border-radius: 8px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .info-label {
            font-size: 0.85rem;
            color: var(--dark);
            opacity: 0.7;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            padding-left: 25px;
        }
        
        .no-reservation {
            text-align: center;
            padding: 50px 30px;
            background: var(--light);
            border-radius: var(--radius);
            margin: 20px 0;
        }
        
        .no-reservation i {
            font-size: 4rem;
            color: var(--secondary);
            margin-bottom: 20px;
        }
        
        .no-reservation h3 {
            color: var(--dark);
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .no-reservation p {
            color: #7f8c8d;
            margin-bottom: 25px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .error-message {
            background: #ffeaa7;
            border-left: 4px solid var(--danger);
            color: var(--danger);
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #eaeaea;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 25px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--success) 100%);
            color: white;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, #5dade2 100%);
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }
            
            .user-info-section {
                grid-template-columns: 1fr;
                padding: 20px;
            }
            
            .reservation-body {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
        
        .footer {
            text-align: center;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9rem;
            border-top: 1px solid #eaeaea;
            margin-top: 30px;
        }
        
        /* Nouveau style pour les informations de réservation */
        .reservation-details {
            background: #f8f9fa;
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 10px;
            border-left: 4px solid var(--accent);
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eaeaea;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--dark);
            min-width: 150px;
        }
        
        .detail-value {
            color: var(--primary);
            text-align: right;
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> Mes Réservations</h1>
            <p>Consultez l'historique de vos réservations de spectacles</p>
        </div>
        
        <div class="content">
            <!-- Section informations utilisateur -->
            <div class="user-info-section">
                <div class="user-info-card">
                    <div class="user-info-icon">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-info-label">Nom du réservant</div>
                    <div class="user-info-value"><?= htmlspecialchars($nom_utilisateur) ?></div>
                </div>
                
                <div class="user-info-card">
                    <div class="user-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="user-info-label">Email</div>
                    <div class="user-info-value"><?= htmlspecialchars($email_utilisateur) ?></div>
                </div>
                
                <div class="user-info-card">
                    <div class="user-info-icon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="user-info-label">Identifiant client</div>
                    <div class="user-info-value">#<?= htmlspecialchars($idspt) ?></div>
                </div>
            </div>
            
            <!-- Compteur de réservations -->
            <?php if (!empty($reservations)): ?>
                <div class="reservation-count">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Vous avez <?php echo count($reservations); ?> réservation(s)</span>
                </div>
            <?php endif; ?>

            <!-- Affichage des erreurs -->
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Erreur :</strong><br>
                        <?php echo $error_message; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Affichage des réservations -->
            <?php if (empty($reservations)): ?>
                <div class="no-reservation">
                    <i class="fas fa-calendar-times"></i>
                    <h3>Aucune réservation trouvée</h3>
                    <p>Vous n'avez pas encore de réservation de spectacle. Explorez notre programmation et réservez votre première place !</p>
                    <a href="reservation.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Faire ma première réservation
                    </a>
                </div>
            <?php else: ?>
                <!-- Liste des réservations -->
                <div class="reservation-list">
                    <?php foreach ($reservations as $index => $reservation): ?>
                        <div class="reservation-card">
                            <div class="reservation-header">
                                <div class="reservation-title">
                                    <i class="fas fa-theater-masks"></i>
                                    <?= htmlspecialchars($reservation['nomspc']) ?>
                                </div>
                                <div class="reservation-badge">
                                    Réservation #<?= $index + 1 ?>
                                </div>
                            </div>
                            
                            <div class="reservation-body">
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-user-circle"></i>
                                        Informations personnelles
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Nom :</span>
                                        <span class="detail-value"><?= htmlspecialchars($nom_utilisateur) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Email :</span>
                                        <span class="detail-value"><?= htmlspecialchars($email_utilisateur) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">ID Client :</span>
                                        <span class="detail-value">#<?= htmlspecialchars($idspt) ?></span>
                                    </div>
                                </div>
                                
                                <div class="info-card">
                                    <div class="info-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Détails de la réservation
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Spectacle :</span>
                                        <span class="detail-value"><?= htmlspecialchars($reservation['nomspc']) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Salle :</span>
                                        <span class="detail-value"><?= htmlspecialchars($reservation['noms']) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Date réservation :</span>
                                        <span class="detail-value"><?= date('d/m/Y à H:i', strtotime($reservation['date_reservation'])) ?></span>
                                    </div>
                                    <div class="detail-row">
                                        <span class="detail-label">Référence :</span>
                                        <span class="detail-value">RES-<?= str_pad($reservation['idr'] ?? $index + 1, 6, '0', STR_PAD_LEFT) ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Section statut -->
                            <div class="reservation-details">
                                <div class="detail-row">
                                    <span class="detail-label">Statut :</span>
                                    <span class="detail-value" style="color: var(--success); font-weight: bold;">
                                        <i class="fas fa-check-circle"></i> Confirmée
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Navigation -->
            <div class="nav-links">
                <a href="reservation.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Nouvelle réservation
                </a>
                <a href="accueil.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; <?= date('Y') ?> Spectacle Réservation System - Vos réservations en toute sécurité</p>
        </div>
    </div>
    
    <script>
        // Animation d'entrée des cartes
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.reservation-card');
            const userCards = document.querySelectorAll('.user-info-card');
            
            // Animation des cartes utilisateur
            userCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });
            
            // Animation des cartes réservation
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 300 + (index * 200));
            });
            
            // Effet de survol amélioré
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    const badge = this.querySelector('.reservation-badge');
                    if (badge) {
                        badge.style.transform = 'scale(1.1)';
                        badge.style.transition = 'transform 0.3s ease';
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    const badge = this.querySelector('.reservation-badge');
                    if (badge) {
                        badge.style.transform = 'scale(1)';
                    }
                });
            });
        });
        
        // Fonction pour imprimer les réservations
        function printReservations() {
            const printContent = document.querySelector('.container').innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = `
                <style>
                    @media print {
                        body { padding: 0; margin: 0; }
                        .container { box-shadow: none; margin: 0; }
                        .btn, .nav-links, .footer { display: none; }
                        .reservation-card { break-inside: avoid; }
                        .user-info-section { background: #f0f0f0 !important; }
                    }
                </style>
                ${printContent}
            `;
            
            window.print();
            document.body.innerHTML = originalContent;
            location.reload();
        }
        
        // Ajouter un bouton d'impression si nécessaire
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelector('.nav-links');
            if (navLinks && document.querySelectorAll('.reservation-card').length > 0) {
                const printBtn = document.createElement('a');
                printBtn.className = 'btn btn-secondary';
                printBtn.innerHTML = '<i class="fas fa-print"></i> Imprimer';
                printBtn.onclick = printReservations;
                navLinks.appendChild(printBtn);
            }
        });
    </script>
</body>
</html>