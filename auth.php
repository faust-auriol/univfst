<?php
// Vérification de sécurité
if (!defined('IN_UNIVDOC')) {
    die('Accès interdit');
}

// Vérifie que la configuration est chargée
if (!isset($pdo)) {
    die('Erreur: Configuration non initialisée');
}

/**
 * Vérifie si un utilisateur est connecté
 */
if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return !empty($_SESSION['user_id']);
    }
}

/**
 * Vérifie si l'utilisateur est admin
 */
if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isLoggedIn() && $_SESSION['role'] === 'admin';
    }
}

/**
 * Connecte un utilisateur
 * @param string $email
 * @param string $password
 * @return bool True si connexion réussie
 */
function login($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id, nom, prenom, mot_de_passe, role FROM utilisateurs WHERE email = ? LIMIT 1");
    $stmt->execute([sanitize($email)]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nom'] = $user['nom'];
        $_SESSION['user_prenom'] = $user['prenom'];
        $_SESSION['user_role'] = $user['role'];
        return true;
    }
    
    return false;
}

/**
 * Déconnecte l'utilisateur
 */
function logout() {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

/**
 * Enregistre un nouvel utilisateur
 */
function register($nom, $prenom, $email, $password, $role = 'etudiant') {
    global $pdo;
    
    // Validation des données
    $nom = sanitize($nom);
    $prenom = sanitize($prenom);
    $email = filter_var(sanitize($email), FILTER_VALIDATE_EMAIL);
    $role = in_array($role, ['etudiant', 'professeur', 'admin']) ? $role : 'etudiant';
    
    if (!$email) {
        return false;
    }
    
    // Vérifie si l'email existe
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        return false;
    }
    
    // Hash du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    
    // Insertion
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role, date_inscription) VALUES (?, ?, ?, ?, ?, NOW())");
    return $stmt->execute([$nom, $prenom, $email, $hashedPassword, $role]);
}

/**
 * Protection des pages privées
 */
function requireAuth() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit();
    }
}

/**
 * Protection des pages admin
 */
function requireAdmin() {
    requireAuth();
    if (!isAdmin()) {
        header('HTTP/1.1 403 Forbidden');
        die('Accès refusé : permissions insuffisantes');
    }
}