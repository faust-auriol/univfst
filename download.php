
<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    die('ID de ressource manquant');
}

$resourceId = (int)$_GET['id'];

try {
    // Récupération des infos de la ressource
    $stmt = $pdo->prepare("SELECT fichier, titre FROM ressources WHERE id = ?");
    $stmt->execute([$resourceId]);
    $resource = $stmt->fetch();
    
    if (!$resource) {
        header('HTTP/1.1 404 Not Found');
        die('Ressource non trouvée');
    }

    // Construction du chemin du fichier
    $relativePath = str_replace('uploads/', '', $resource['fichier']);
    $filePath = rtrim(UPLOAD_DIR, '/') . '/' . ltrim($relativePath, '/');

    // Protection contre les attaques par traversal
    if (preg_match('/\.\.(\/|\\\)/', $resource['fichier'])) {
        header('HTTP/1.1 400 Bad Request');
        die('Chemin de fichier invalide');
    }

    // Vérification du fichier
    if (!is_file($filePath)) {
        error_log("[Download Error] File not found at: " . $filePath);
        error_log("DEBUG - UPLOAD_DIR: " . UPLOAD_DIR);
        error_log("DEBUG - Relative path: " . $relativePath);
        header('HTTP/1.1 404 Not Found');
        die('Fichier non trouvé');
    }

    // Sécurisation du nom de fichier pour le téléchargement
    $cleanName = preg_replace('/[^\w\-\.]/', '_', $resource['titre']);
    $extension = pathinfo($resource['fichier'], PATHINFO_EXTENSION);
    $downloadName = $cleanName . ($extension ? '.' . $extension : '');

    // En-têtes pour le téléchargement
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($filePath));
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    
    // Nettoyage du buffer et envoi du fichier
    ob_clean();
    flush();
    readfile($filePath);
    exit;
    
} catch (PDOException $e) {
    error_log("Download Error: " . $e->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    die('Erreur lors du téléchargement');
}