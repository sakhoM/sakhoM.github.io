<?php
/**
 * Fichier : reservation.php
 * Description : Page simple pour réserver un spectacle
 */

session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['idspt'])) {
    $_SESSION['erreur'] = "Vous devez être connecté pour réserver";
    header("Location: connexion.php");
    exit();
}

// Récupérer les spectacles depuis la base de données
$spectacles = [];
$sql_spectacles = "SELECT idspc, nomspc FROM spectacle";
$result_spectacles = mysqli_query($connexion, $sql_spectacles);
if ($result_spectacles) {
    $spectacles = mysqli_fetch_all($result_spectacles, MYSQLI_ASSOC);
}

// Récupérer les salles depuis la base de données
$salles = [];
$sql_salles = "SELECT nums, noms FROM salle";
$result_salles = mysqli_query($connexion, $sql_salles);
if ($result_salles) {
    $salles = mysqli_fetch_all($result_salles, MYSQLI_ASSOC);
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idspc = $_POST['spectacle'];
    $nums = $_POST['salle'];
    $idspt = $_SESSION['idspt'];
    
    // Insérer la réservation
    $sql = "INSERT INTO reservation (idspt, idspc, nums) 
            VALUES ('$idspt', '$idspc', '$nums')";
    
    if (mysqli_query($connexion, $sql)) {
        $_SESSION['succes'] = "Réservation réussie !";
        header("Location: mes_reservation.php");
        exit();
    } else {
        $_SESSION['erreur'] = "Erreur de réservation: " . mysqli_error($connexion);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un Spectacle</title>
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
        
        .container {
            max-width: 600px;
            width: 100%;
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
            gap: 8px;
        }
        
        .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            background: white;
            transition: var(--transition);
        }
        
        .form-select:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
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
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--success) 100%);
            color: white;
            width: 100%;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .nav-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eaeaea;
            flex-wrap: wrap;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary) 0%, #5dade2 100%);
            color: white;
            padding: 12px 25px;
            font-size: 1rem;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .error {
            background: #ffeaa7;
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
            background: #d1f2eb;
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
        
        @media (max-width: 768px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .content {
                padding: 20px;
            }
            
            .nav-links {
                flex-direction: column;
                align-items: center;
            }
            
            .btn-secondary {
                width: 100%;
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-ticket-alt"></i> Réserver un Spectacle</h1>
            <p>Choisissez votre spectacle et votre salle préférés</p>
        </div>
        
        <div class="content">
            <!-- CODE PHP ORIGINAL POUR LES MESSAGES -->
            <?php
            if (isset($_SESSION['erreur'])) {
                echo '<div class="error"><i class="fas fa-exclamation-triangle"></i>' . $_SESSION['erreur'] . '</div>';
                unset($_SESSION['erreur']);
            }
            if (isset($_SESSION['succes'])) {
                echo '<div class="success"><i class="fas fa-check-circle"></i>' . $_SESSION['succes'] . '</div>';
                unset($_SESSION['succes']);
            }
            ?>

            <!-- FORMULAIRE ORIGINAL -->
            <form method="POST">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-theater-masks"></i>
                        Choisir un spectacle :
                    </label>
                    <select name="spectacle" class="form-select" required>
                        <option value="">-- Sélectionnez un spectacle --</option>
                        <?php foreach ($spectacles as $spectacle): ?>
                            <option value="<?= $spectacle['idspc'] ?>">
                                <?= htmlspecialchars($spectacle['nomspc']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-map-marker-alt"></i>
                        Choisir une salle :
                    </label>
                    <select name="salle" class="form-select" required>
                        <option value="">-- Sélectionnez une salle --</option>
                        <?php foreach ($salles as $salle): ?>
                            <option value="<?= $salle['nums'] ?>">
                                <?= htmlspecialchars($salle['noms']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check-circle"></i> Confirmer la réservation
                </button>
            </form>

            <!-- NAVIGATION ORIGINALE AVEC DESIGN AMÉLIORÉ -->
            <div class="nav-links">
                <a href="accueil.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <a href="mes_reservation.php" class="btn btn-secondary">
                    <i class="fas fa-ticket-alt"></i> Mes réservations
                </a>
            </div>
        </div>
    </div>
</body>
</html>