<?php
// Bloque l'accès direct au fichier
defined('IN_UNIVDOC') or die('Accès interdit');

// Configuration de la base de données
define('DB_HOST', 'sql102.infinityfree.com');
define('DB_NAME', 'if0_38679332_sitefac');
define('DB_USER', 'if0_38679332');
define('DB_PASS', 'Fa069085824');

// Initialisation de la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion PDO avec gestion d'erreurs
try {
    $pdo = new PDO(
        'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Erreur DB: ' . $e->getMessage());
    die('Erreur de connexion à la base de données');
}

/**
 * Nettoie les données utilisateur
 * @param string $data Donnée à nettoyer
 * @return string Donnée nettoyée
 */
if (!function_exists('sanitize')) {
    function sanitize($data) {
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }
}

/**
 * Tronque un texte
 * @param string $text Texte à tronquer
 * @param int $length Longueur maximale
 * @return string Texte tronqué
 */
if (!function_exists('truncateText')) {
    function truncateText($text, $length = 100) {
        $text = trim($text);
        if (mb_strlen($text) > $length) {
            $text = mb_substr($text, 0, $length) . '...';
        }
        return $text;
    }
}
/**
 * Tronque un texte à une longueur spécifique
 * @param string $text Texte à tronquer
 * @param int $length Longueur maximale
 * @return string Texte tronqué
 */
if (!function_exists('truncateDescription')) {
    function truncateDescription($text, $length = 100) {
        if (mb_strlen($text) > $length) {
            return mb_substr($text, 0, $length) . '...';
        }
        return $text;
    }
}
// Chemin vers le dossier uploads (à ajouter dans config.php)
define('UPLOAD_DIR', __DIR__ . '/uploads/');


?>