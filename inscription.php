<?php
/**
 * Fichier : inscription.php
 * Description : Formulaire d'inscription pour créer un nouveau compte
 */

session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Spectacle Réservation</title>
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
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            padding: 5px;
            transition: var(--transition);
        }
        
        .toggle-password:hover {
            color: var(--secondary);
        }
        
        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .strength-bar {
            flex: 1;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            background: var(--danger);
            transition: var(--transition);
        }
        
        .strength-fill.weak { width: 33%; background: var(--danger); }
        .strength-fill.medium { width: 66%; background: var(--warning); }
        .strength-fill.strong { width: 100%; background: var(--success); }
        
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
            <h1><i class="fas fa-user-plus"></i> Inscription</h1>
            <p>Créez votre compte personnel</p>
        </div>
        
        <div class="content">
            <?php
            if (isset($_SESSION['erreur'])) {
                echo '<div class="error"><i class="fas fa-exclamation-triangle"></i>' . $_SESSION['erreur'] . '</div>';
                unset($_SESSION['erreur']);
            }
            ?>
            
            <form action="traitement_inscription.php" method="POST" id="registerForm">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Nom d'utilisateur :
                    </label>
                    <input type="text" name="nomUtilisateur" class="form-input" required placeholder="Votre nom d'utilisateur">
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email :
                    </label>
                    <input type="email" name="email" class="form-input" required placeholder="votre@email.com">
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Mot de passe :
                    </label>
                    <div class="password-container">
                        <input type="password" name="motDePasse" id="password" class="form-input" required placeholder="Votre mot de passe">
                        <button type="button" class="toggle-password" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength">
                        <span id="strengthText">Force du mot de passe</span>
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Confirmer mot de passe :
                    </label>
                    <div class="password-container">
                        <input type="password" name="confirmMotDePasse" id="confirmPassword" class="form-input" required placeholder="Confirmez votre mot de passe">
                        <button type="button" class="toggle-password" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div id="passwordMatch" style="margin-top: 8px; font-size: 0.85rem;"></div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> S'inscrire
                </button>
            </form>
            
            <div class="link">
                <p>Déjà un compte ? <a href="connexion.php"><i class="fas fa-sign-in-alt"></i> Se connecter</a></p>
            </div>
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
        
        // Toggle mot de passe
        const togglePassword = document.getElementById('togglePassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        
        function setupPasswordToggle(button, input) {
            button.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                const icon = this.querySelector('i');
                if (type === 'password') {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                } else {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                }
            });
        }
        
        setupPasswordToggle(togglePassword, passwordInput);
        setupPasswordToggle(toggleConfirmPassword, confirmPasswordInput);
        
        // Vérification force du mot de passe
        function checkPasswordStrength(password) {
            let strength = 0;
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            if (password.length >= 8) strength++;
            if (/[a-z]/.test(password)) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            // Mise à jour visuelle
            strengthFill.className = 'strength-fill';
            if (password.length === 0) {
                strengthText.textContent = 'Force du mot de passe';
                strengthFill.style.width = '0%';
            } else if (strength <= 2) {
                strengthText.textContent = 'Faible';
                strengthText.style.color = 'var(--danger)';
                strengthFill.classList.add('weak');
            } else if (strength <= 4) {
                strengthText.textContent = 'Moyen';
                strengthText.style.color = 'var(--warning)';
                strengthFill.classList.add('medium');
            } else {
                strengthText.textContent = 'Fort';
                strengthText.style.color = 'var(--success)';
                strengthFill.classList.add('strong');
            }
        }
        
        // Vérification correspondance des mots de passe
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            const matchDiv = document.getElementById('passwordMatch');
            
            if (confirmPassword.length === 0) {
                matchDiv.innerHTML = '';
                return;
            }
            
            if (password === confirmPassword) {
                matchDiv.innerHTML = '<i class="fas fa-check" style="color: var(--success);"></i> Les mots de passe correspondent';
                matchDiv.style.color = 'var(--success)';
            } else {
                matchDiv.innerHTML = '<i class="fas fa-times" style="color: var(--danger);"></i> Les mots de passe ne correspondent pas';
                matchDiv.style.color = 'var(--danger)';
            }
        }
        
        // Écouteurs d'événements
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });
        
        confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        
        // Validation du formulaire
        const registerForm = document.getElementById('registerForm');
        registerForm.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            // Vérifier correspondance des mots de passe
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas !');
                return;
            }
            
            // Vérifier force du mot de passe (optionnel)
            if (password.length < 6) {
                e.preventDefault();
                alert('Le mot de passe doit contenir au moins 6 caractères');
                return;
            }
        });
        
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