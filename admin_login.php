<?php
/**
 * Fichier : admin_login.php
 * Description : Connexion administrateur séparée
 */

session_start();

// Si déjà connecté en admin, rediriger vers le dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard_final.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --admin-primary: #1a237e;
            --admin-secondary: #283593;
            --admin-accent: #3949ab;
            --admin-danger: #d32f2f;
            --admin-success: #388e3c;
            --admin-warning: #f57c00;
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
            background: linear-gradient(135deg, #1a237e 0%, #283593 100%);
            color: white;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .admin-container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: var(--radius);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .admin-header {
            background: rgba(0, 0, 0, 0.2);
            padding: 40px 30px;
            text-align: center;
            border-bottom: 3px solid var(--admin-accent);
        }
        
        .admin-header h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            color: white;
        }
        
        .admin-header p {
            opacity: 0.9;
            font-size: 1rem;
            color: #b0b0ff;
        }
        
        .admin-form {
            padding: 40px 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: #e0e0ff;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 1rem;
            color: white;
            transition: var(--transition);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--admin-accent);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 0 3px rgba(57, 73, 171, 0.3);
        }
        
        .btn-admin {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            text-align: center;
            justify-content: center;
            width: 100%;
            background: linear-gradient(135deg, var(--admin-accent) 0%, #303f9f 100%);
            color: white;
            margin-top: 20px;
        }
        
        .btn-admin:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(57, 73, 171, 0.4);
        }
        
        .admin-alert {
            background: rgba(211, 47, 47, 0.2);
            border-left: 4px solid var(--admin-danger);
            color: #ffcdd2;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .back-link a {
            color: #8c9eff;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-link a:hover {
            color: white;
        }
        
        .admin-badge {
            display: inline-block;
            background: rgba(57, 73, 171, 0.3);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-top: 10px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        @media (max-width: 768px) {
            .admin-header h1 {
                font-size: 2rem;
            }
            
            .admin-form {
                padding: 30px 20px;
            }
            
            .btn-admin {
                padding: 16px 25px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-lock"></i> Administration</h1>
            <p>Accès réservé aux administrateurs</p>
            <div class="admin-badge">
                <i class="fas fa-shield-alt"></i> Zone sécurisée
            </div>
        </div>
        
        <div class="admin-form">
            <?php
            if (isset($_SESSION['admin_error'])) {
                echo '<div class="admin-alert"><i class="fas fa-exclamation-triangle"></i>' . $_SESSION['admin_error'] . '</div>';
                unset($_SESSION['admin_error']);
            }
            ?>
            
            <form action="admin_auth.php" method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user-shield"></i>
                        Identifiant Admin :
                    </label>
                    <input type="text" name="admin_username" class="form-input" required 
                           placeholder="admin" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-key"></i>
                        Mot de passe :
                    </label>
                    <input type="password" name="admin_password" class="form-input" required 
                           placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-admin">
                    <i class="fas fa-sign-in-alt"></i> Accéder au Dashboard
                </button>
            </form>
            
            <div class="back-link">
                <p><a href="accueil.php"><i class="fas fa-arrow-left"></i> Retour au site public</a></p>
            </div>
        </div>
    </div>
    
    <script>
        // Animation d'entrée
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.querySelector('.admin-container');
            const formGroups = document.querySelectorAll('.form-group');
            
            container.style.opacity = '0';
            container.style.transform = 'translateY(30px) scale(0.95)';
            
            setTimeout(() => {
                container.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0) scale(1)';
            }, 100);
            
            // Animation séquentielle
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    group.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateX(0)';
                }, 500 + (index * 200));
            });
        });
        
        // Effet de sécurité sur le formulaire
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const password = this.querySelector('input[name="admin_password"]');
            if (password.value.length < 6) {
                e.preventDefault();
                password.style.borderColor = 'var(--admin-danger)';
                password.style.animation = 'shake 0.5s';
                setTimeout(() => {
                    password.style.animation = '';
                }, 500);
            }
        });
        
        // Style pour l'animation shake
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                20%, 40%, 60%, 80% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>