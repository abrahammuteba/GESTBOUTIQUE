<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
        exit;
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion | GestBoutique</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <div class="login-card card">
        <div class="card-header">
            <div class="logo-container">
                <i class="fas fa-store logo-icon"></i>
            </div>
            <h2 class="mb-2">GestBoutique</h2>
            <p class="mb-0">Connectez-vous à votre compte</p>
        </div>
        <div class="card-body">
            <?php if (!empty($erreur)): ?>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <span><?= $erreur ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Adresse email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <input type="email" name="email" class="form-control" placeholder="votre@email.com" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" name="mot_de_passe" class="form-control" placeholder="Votre mot de passe" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
                
                <div class="text-center mb-3">
                    <a href="#" class="text-decoration-none">Mot de passe oublié ?</a>
                </div>
                
                <div class="divider">Ou</div>
                
                <div class="text-center">
                    <p class="mb-0">Pas de compte ? 
                        <a href="register.php" class="fw-semibold text-decoration-none">Créer un compte</a>
                    </p>
                </div>
            </form>
            
            <div class="feature-list">
                <li><i class="fas fa-check-circle"></i> Gestion complète de stock</li>
                <li><i class="fas fa-check-circle"></i> Rapports détaillés</li>
                <li><i class="fas fa-check-circle"></i> Interface intuitive</li>
            </div>
        </div>
        
        <div class="card-footer footer-links bg-transparent border-0">
            <p class="mb-0">&copy; 2025 Mson MM. Tous droits réservés.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
