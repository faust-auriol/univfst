<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Redirige si déjà connecté
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = false;
$nom = $prenom = $email = $role = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données (identique à votre version originale)
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'etudiant';

    // Validation (identique à votre version originale)
    if (empty($nom)) $errors['nom'] = 'Le nom est requis';
    if (empty($prenom)) $errors['prenom'] = 'Le prénom est requis';
    if (empty($email)) {
        $errors['email'] = 'L\'email est requis';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email invalide';
    }
    if (empty($password)) {
        $errors['password'] = 'Le mot de passe est requis';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Le mot de passe doit faire au moins 8 caractères';
    }
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = 'Les mots de passe ne correspondent pas';
    }
    if (!in_array($role, ['etudiant', 'professeur'])) {
        $role = 'etudiant';
    }

    // Tentative d'inscription
    if (empty($errors)) {
        if (register($nom, $prenom, $email, $password, $role)) {
            $success = true;
            $nom = $prenom = $email = $role = '';
        } else {
            $errors['general'] = 'Une erreur est survenue. L\'email est peut-être déjà utilisé.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Univdoc</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Univdoc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Styles spécifiques à la page de register */
        .register-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .register-title {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .register-form .form-group {
            margin-bottom: 1.25rem;
        }
        .register-form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }
        .register-form input[type="text"],
        .register-form input[type="email"],
        .register-form input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .register-error {
            color: #e74c3c;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }
        .register-success {
            color: #2ecc71;
            background: #e8f8f0;
            padding: 0.75rem;
            border-radius: 4px;
            margin-bottom: 1.25rem;
            text-align: center;
        }
        .register-btn {
            width: 100%;
            padding: 0.75rem;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        .register-btn:hover {
            background: #2980b9;
        }
        .register-links {
            margin-top: 1.5rem;
            text-align: center;
        }
        .register-links a {
            color: #3498db;
            text-decoration: none;
        }
        .register-links a:hover {
            text-decoration: underline;
        }
        .role-selector {
            display: flex;
            gap: 1rem;
            margin: 1.5rem 0;
        }
        .role-option {
            flex: 1;
            text-align: center;
        }
        .role-option input[type="radio"] {
            display: none;
        }
        .role-option label {
            display: block;
            padding: 1rem;
            background: #f5f5f5;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .role-option input[type="radio"]:checked + label {
            background: #3498db;
            color: white;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #7f8c8d;
        }
    </style>
</head>
<body class="register-page">
    <?php include 'header.php'; ?>

    <main class="main-content">
        <div class="container register-container">
            <h1 class="register-title">Inscription</h1>

            <?php if ($success): ?>
                <div class="register-success">
                    Inscription réussie ! Vous pouvez maintenant vous connecter.
                </div>
            <?php endif; ?>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($errors['general']) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php" class="register-form">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
                    <?php if (isset($errors['nom'])): ?>
                        <span class="register-error"><?= htmlspecialchars($errors['nom']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
                    <?php if (isset($errors['prenom'])): ?>
                        <span class="register-error"><?= htmlspecialchars($errors['prenom']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                    <?php if (isset($errors['email'])): ?>
                        <span class="register-error"><?= htmlspecialchars($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe (8 caractères minimum)</label>
                    <input type="password" id="password" name="password" required>
                    <?php if (isset($errors['password'])): ?>
                        <span class="register-error"><?= htmlspecialchars($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirmer le mot de passe</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <?php if (isset($errors['confirm_password'])): ?>
                        <span class="register-error"><?= htmlspecialchars($errors['confirm_password']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label>Je suis :</label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" id="role_etudiant" name="role" value="etudiant" <?= $role === 'etudiant' ? 'checked' : '' ?>>
                            <label for="role_etudiant">Étudiant</label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_professeur" name="role" value="professeur" <?= $role === 'professeur' ? 'checked' : '' ?>>
                            <label for="role_professeur">Professeur</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    S'inscrire
                </button>

                <div class="register-links">
                    Déjà un compte ? <a href="login.php">Connectez-vous</a>
                </div>
            </form>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>