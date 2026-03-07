<?php
/**
 * Fichier : accueil.php
 * Description : Page d'accueil protégée, accessible uniquement aux utilisateurs connectés
 */

session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['idspt'])) {
    $_SESSION['erreur'] = "Vous devez être connecté pour accéder à cette page";
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Spectacle Réservation</title>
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
            --warning: #f39c12;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
            position: relative;
        }

        #dynamic-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            transition: opacity 2s ease-in-out;
            background-size: cover;
            background-position: center;
            opacity: 0.3;
            filter: brightness(0.7);
        }

        .container {
            max-width: 1100px;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin: 0 auto;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 25px;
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
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .main-content {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 25px;
            padding: 30px;
            min-height: 55vh;
        }

        /* Colonne de gauche - Cartes fonctionnalités */
        .features-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .feature-card {
            background: white;
            border-radius: var(--radius);
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
            border: 2px solid transparent;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: var(--accent);
        }

        .feature-icon {
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 15px;
            display: inline-block;
            width: 60px;
            height: 60px;
            line-height: 60px;
            background: linear-gradient(135deg, var(--light) 0%, #e8f4fc 100%);
            border-radius: 50%;
            text-align: center;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
            color: white;
            background: linear-gradient(135deg, var(--secondary) 0%, #5dade2 100%);
        }

        .feature-card h3 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 1.2rem;
        }

        .feature-card p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--success) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, #5dade2 100%);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        /* Colonne de droite - Informations utilisateur */
        .info-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
            border-radius: var(--radius);
            padding: 25px;
            text-align: center;
            color: var(--dark);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--success) 100%);
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .user-avatar {
            font-size: 2.2rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .user-name {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .user-stats {
            background: white;
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            flex: 1;
        }

        .user-stats h3 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--light);
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(236, 240, 241, 0.5);
        }

        .stat-item:last-child {
            border-bottom: none;
        }

        .stat-label {
            color: var(--dark);
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .stat-value {
            font-weight: 600;
            color: var(--primary);
            font-size: 0.95rem;
        }

        /* Section Slides - Positionnement chirurgical */
        .slides-section {
            background: linear-gradient(135deg, var(--primary) 0%, #34495e 100%);
            margin: 0 30px 30px 30px;
            border-radius: var(--radius);
            padding: 25px;
            position: relative;
            overflow: hidden;
            border-top: 3px solid var(--accent);
        }

        .slides-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            height: 120px;
        }

        .slide-item {
            flex: 1;
            text-align: center;
            padding: 15px;
            position: relative;
            z-index: 2;
            transition: var(--transition);
            opacity: 0.9;
        }

        .slide-item.active {
            opacity: 1;
            transform: scale(1.05);
        }

        .slide-icon {
            font-size: 2.2rem;
            color: var(--accent);
            margin-bottom: 12px;
            display: block;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
            display: block;
            margin-bottom: 5px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide-label {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Flash gris sur le slide */
        .slide-flash {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.15),
                    transparent);
            z-index: 1;
            opacity: 0;
            pointer-events: none;
        }

        @keyframes slideFlash {
            0% {
                transform: translateX(-100%);
                opacity: 0;
            }

            15% {
                opacity: 1;
            }

            85% {
                opacity: 1;
            }

            100% {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .flash-active {
            animation: slideFlash 2s ease-in-out;
        }

        /* Séparateurs entre les slides */
        .slide-separator {
            width: 1px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            position: absolute;
            top: 25px;
        }

        .separator-1 {
            left: 33.333%;
        }

        .separator-2 {
            left: 66.666%;
        }

        /* Boutons d'action */
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            padding: 0 30px 30px 30px;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger) 0%, #c0392b 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 20px;
                min-height: auto;
            }

            .slides-container {
                height: 100px;
            }

            .slide-icon {
                font-size: 1.8rem;
                height: 45px;
            }

            .slide-number {
                font-size: 1.5rem;
                height: 35px;
            }
        }

        @media (max-width: 768px) {
            .container {
                max-width: 100%;
            }

            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 1.5rem;
            }

            .main-content {
                padding: 20px;
            }

            .slides-section {
                margin: 0 20px 20px 20px;
                padding: 20px;
            }

            .slides-container {
                flex-direction: column;
                height: auto;
                gap: 25px;
            }

            .slide-item {
                width: 100%;
                padding: 15px 0;
            }

            .slide-separator {
                display: none;
            }

            .slide-icon,
            .slide-number,
            .slide-label {
                height: auto;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
                padding: 0 20px 20px 20px;
            }

            .btn {
                width: 100%;
                max-width: 250px;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.3rem;
                flex-direction: column;
                gap: 8px;
            }

            .feature-card {
                padding: 20px;
            }

            .feature-icon {
                width: 50px;
                height: 50px;
                line-height: 50px;
                font-size: 1.6rem;
            }

            .welcome-card,
            .user-stats {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div id="dynamic-bg"></div>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-tachometer-alt"></i> Tableau de Bord</h1>
            <p>Bienvenue dans votre espace personnel</p>
        </div>

        <div class="main-content">
            <!-- Colonne de gauche - Cartes fonctionnalités -->
            <div class="features-column">
                <!-- Carte 1: Réserver un spectacle -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    <h3>Réserver un spectacle</h3>
                    <p>Choisissez et réservez vos places de spectacle en quelques clics.</p>
                    <a href="reservation.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Réserver
                    </a>
                </div>

                <!-- Carte 2: Mes réservations -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Mes réservations</h3>
                    <p>Consultez et gérez toutes vos réservations passées et à venir.</p>
                    <a href="mes_reservation.php" class="btn btn-secondary">
                        <i class="fas fa-list"></i> Voir
                    </a>
                </div>
            </div>

            <!-- Colonne de droite - Informations utilisateur -->
            <div class="info-column">
                <div class="welcome-card">
                    <div class="user-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <div class="user-name">
                        <?php echo htmlspecialchars($_SESSION['nomsp'] ?? 'Utilisateur'); ?>
                    </div>
                    <p style="color: #666; font-size: 0.85rem; margin-top: 5px;">
                        Connecté depuis <?php echo date('d/m/Y'); ?>
                    </p>
                </div>

                <div class="user-stats">
                    <h3>
                        <i class="fas fa-chart-line"></i> Vos informations
                    </h3>
                    <div class="stat-item">
                        <span class="stat-label">Identifiant</span>
                        <span class="stat-value">#<?php echo htmlspecialchars($_SESSION['idspt'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Nom</span>
                        <span class="stat-value"><?php echo htmlspecialchars($_SESSION['nomsp'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Email</span>
                        <span class="stat-value"><?php echo htmlspecialchars($_SESSION['mail'] ?? 'N/A'); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Statut</span>
                        <span class="stat-value" style="color: var(--success);">
                            <i class="fas fa-check-circle"></i> Connecté
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Slides - Positionnement chirurgical -->
        <div class="slides-section">
            <div class="slide-flash" id="slideFlash"></div>

            <div class="slides-container">
                <!-- Slide 1: Sécurisé -->
                <div class="slide-item active" id="slide1">
                    <span class="slide-icon">
                        <i class="fas fa-shield-alt"></i>
                    </span>
                    <span class="slide-number">100%</span>
                    <span class="slide-label">Sécurisé</span>
                </div>

                <!-- Séparateur 1 -->
                <div class="slide-separator separator-1"></div>

                <!-- Slide 2: Disponible -->
                <div class="slide-item" id="slide2">
                    <span class="slide-icon">
                        <i class="fas fa-clock"></i>
                    </span>
                    <span class="slide-number">24/7</span>
                    <span class="slide-label">Disponible</span>
                </div>

                <!-- Séparateur 2 -->
                <div class="slide-separator separator-2"></div>

                <!-- Slide 3: Premium -->
                <div class="slide-item" id="slide3">
                    <span class="slide-icon">
                        <i class="fas fa-star"></i>
                    </span>
                    <span class="slide-number">Premium</span>
                    <span class="slide-label">Qualité</span>
                </div>
            </div>
        </div>

        <!-- Boutons d'action -->
        <!-- Dans accueil.php, cherchez la section action-buttons -->
        <div class="action-buttons">
            <a href="reservation.php" class="btn btn-primary">
                <i class="fas fa-ticket-alt"></i> Nouvelle réservation
            </a>
            <a href="mes_reservation.php" class="btn btn-secondary">
                <i class="fas fa-history"></i> Historique
            </a>

          

            <a href="deconnexion.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <script>
        // Carrousel de fond dynamique
        const warmBackgrounds = [
            'https://images.unsplash.com/photo-1558564079-052441995a9a?fit=crop&w=1500&q=80',
            'https://images.unsplash.com/photo-1542435503-9d0473a27a81?fit=crop&w=1500&q=80',
            'https://images.unsplash.com/photo-1510784715327-a6506d2bd481?fit=crop&w=1500&q=80'
        ];

        const bgElement = document.getElementById('dynamic-bg');
        let currentIndex = 0;

        function changeBackground() {
            bgElement.style.opacity = 0;

            setTimeout(() => {
                bgElement.style.backgroundImage = `url('${warmBackgrounds[currentIndex]}')`;
                bgElement.style.opacity = 0.3;

                currentIndex = (currentIndex + 1) % warmBackgrounds.length;
            }, 2000);
        }

        // Initialisation du carrousel
        changeBackground();
        setInterval(changeBackground, 8000);

        // Animation des slides
        document.addEventListener('DOMContentLoaded', function () {
            const slides = document.querySelectorAll('.slide-item');
            const slideFlash = document.getElementById('slideFlash');
            let currentSlide = 0;
            let flashInterval;

            // Fonction pour changer le slide actif
            function changeSlide() {
                // Retirer la classe active de tous les slides
                slides.forEach(slide => slide.classList.remove('active'));

                // Ajouter la classe active au slide courant
                slides[currentSlide].classList.add('active');

                // Déclencher le flash
                slideFlash.classList.remove('flash-active');
                void slideFlash.offsetWidth; // Trigger reflow
                slideFlash.classList.add('flash-active');

                // Passer au slide suivant
                currentSlide = (currentSlide + 1) % slides.length;
            }

            // Démarrer l'animation des slides
            changeSlide(); // Premier changement immédiat
            const slideInterval = setInterval(changeSlide, 3000); // Changement toutes les 3 secondes

            // Animation d'entrée des cartes
            const cards = document.querySelectorAll('.feature-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(15px)';

                setTimeout(() => {
                    card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 * index);
            });

            // Arrêter l'animation au survol
            const slidesSection = document.querySelector('.slides-section');
            slidesSection.addEventListener('mouseenter', () => {
                clearInterval(slideInterval);
            });

            slidesSection.addEventListener('mouseleave', () => {
                // Redémarrer l'intervalle après la sortie
                setInterval(changeSlide, 3000);
            });
        });

        // Effet de flash supplémentaire aléatoire
        function triggerRandomFlash() {
            const slideFlash = document.getElementById('slideFlash');
            if (Math.random() > 0.7) { // 30% de chance
                slideFlash.classList.remove('flash-active');
                void slideFlash.offsetWidth;
                slideFlash.classList.add('flash-active');
            }
        }

        // Flash aléatoire toutes les 5-10 secondes
        setInterval(triggerRandomFlash, 5000 + Math.random() * 5000);
    </script>
</body>

</html>