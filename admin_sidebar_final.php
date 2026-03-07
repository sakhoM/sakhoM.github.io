<?php
?>
<div class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <div class="admin-logo">
                <i class="fas fa-crown"></i>
            </div>
            <div class="logo-text">ADMIN PRO</div>
            <div class="logo-subtext">SUPER ADMIN</div>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="admin_dashboard_final.php" class="nav-item active">
            <div class="nav-icon">
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <span class="nav-text">Tableau de Bord</span>
            <span class="nav-badge">PRO</span>
        </a>
        
        <a href="admin_users.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-users-cog"></i>
            </div>
            <span class="nav-text">Gestion Utilisateurs</span>
            <span class="nav-badge"><?php 
                require_once 'config.php';
                $count = mysqli_query($connexion, "SELECT COUNT(*) FROM spectateur");
                echo mysqli_fetch_array($count)[0];
            ?></span>
        </a>
        
        <a href="admin_reservations.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <span class="nav-text">Toutes les Réservations</span>
            <span class="nav-badge"><?php 
                $count = mysqli_query($connexion, "SELECT COUNT(*) FROM reservation");
                echo mysqli_fetch_array($count)[0];
            ?></span>
        </a>
        
        <a href="admin_spectacles.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-theater-masks"></i>
            </div>
            <span class="nav-text">Spectacles</span>
            <span class="nav-badge"><?php 
                $count = mysqli_query($connexion, "SELECT COUNT(*) FROM spectacle");
                echo mysqli_fetch_array($count)[0];
            ?></span>
        </a>
        
        <a href="admin_salles.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <span class="nav-text">Salles</span>
            <span class="nav-badge"><?php 
                $count = mysqli_query($connexion, "SELECT COUNT(*) FROM salle");
                echo mysqli_fetch_array($count)[0];
            ?></span>
        </a>
        
        <!-- <a href="admin_reports.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-chart-pie"></i>
            </div>
            <span class="nav-text">Rapports Analytics</span>
            <span class="nav-badge">VIP</span>
        </a>
        
        <a href="admin_settings.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-sliders-h"></i>
            </div>
            <span class="nav-text">Paramètres Système</span>
        </a> -->
        
        <a href="accueil.php" class="nav-item">
            <div class="nav-icon">
                <i class="fas fa-external-link-alt"></i>
            </div>
            <span class="nav-text">Voir Site Public</span>
        </a>
    </nav>
    
    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="profile-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="profile-info">
                <h4><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></h4>
                <p><?php echo htmlspecialchars($_SESSION['admin_email'] ?? 'admin@system.com'); ?></p>
            </div>
        </div>
        <button class="logout-btn" onclick="window.location.href='deconnexion.php'">
            <i class="fas fa-sign-out-alt"></i>
            Déconnexion Sécurisée
        </button>
    </div>
</div>

<button class="sidebar-toggle" style="display: none;">
    <i class="fas fa-bars"></i>
</button>