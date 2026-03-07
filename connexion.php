<?php
/**
 * Fichier : connexion.php
 * Description : Formulaire de connexion pour accéder à son compte
 * Thème : Chaleureux, Dynamique (via JS)
 */

session_start();

// Si déjà connecté, rediriger vers l'accueil
if (isset($_SESSION['idUtilisateur'])) {
    header("Location: accueil.php");
    exit();
}

// Variables pour les messages d'erreur/succès (à vider après affichage)
$messageErreur = isset($_SESSION['erreur']) ? $_SESSION['erreur'] : null;
$messageSucces = isset($_SESSION['succes']) ? $_SESSION['succes'] : null;
unset($_SESSION['erreur'], $_SESSION['succes']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - Spectacle Réservation</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            max-width: 500px;
            width: 100%;
            background: rgba(255, 255, 255, 0.98);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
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
            font-size: 2.2rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 1rem;
        }
        
        .content {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            transition: var(--transition);
            font-family: inherit;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 15px 30px;
            border: none;
            border-radius: 30px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
            justify-content: center;
            width: 100%;
            font-family: inherit;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--success) 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .error {
            background: #ffebee;
            border-left: 4px solid var(--danger);
            color: var(--danger);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .success {
            background: #e8f5e9;
            border-left: 4px solid var(--success);
            color: var(--success);
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .link {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eaeaea;
            color: #666;
        }
        
        .link a {
            color: var(--secondary);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .link a:hover {
            color: var(--primary);
        }
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .content {
                padding: 25px;
            }
            
            .btn {
                padding: 14px 25px;
                font-size: 1rem;
            }
        }
        
        @media (max-width: 480px) {
            .header h1 {
                font-size: 1.6rem;
                flex-direction: column;
                gap: 10px;
            }
            
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div id="dynamic-bg"></div>
    
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-sign-in-alt"></i> Connexion</h1>
            <p>Accédez à votre espace personnel</p>
        </div>
        
        <div class="content">
            <?php
            if ($messageErreur) {
                echo '<div class="error"><i class="fas fa-exclamation-triangle"></i>' . $messageErreur . '</div>';
            }
            if ($messageSucces) {
                echo '<div class="success"><i class="fas fa-check-circle"></i>' . $messageSucces . '</div>';
            }
            ?>
            
            <form action="traitement_connexion.php" method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email :
                    </label>
                    <input type="email" name="email" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Mot de passe :
                    </label>
                    <input type="password" name="motDePasse" class="form-input" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Accéder à mon Compte
                </button>
            </form>
            
            <div class="link">
                <p>Pas encore de compte ? <a href="inscription.php"><i class="fas fa-user-plus"></i> S'inscrire ici</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // URLs d'images de fonds chaleureux (bois, feu de cheminée, forêt d'automne)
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
        
        // --- Code JS essentiel : Lancement du carrousel de fond ---
        changeBackground();
        setInterval(changeBackground, 8000);
        
        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.container');
            const formGroups = document.querySelectorAll('.form-group');
            
            container.style.opacity = '0';
            container.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                container.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }, 100);
            
            // Animation séquentielle des champs
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(10px)';
                
                setTimeout(() => {
                    group.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, 300 + (index * 100));
            });
        });
    </script>
</body>
</html>