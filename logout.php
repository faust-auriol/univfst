<?php
// Définir la constante de sécurité
define('IN_UNIVDOC', true);

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inclure les fichiers nécessaires
require_once __DIR__.'/config.php';
require_once __DIR__.'/auth.php';

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['user_id'])) {
    // Journaliser la déconnexion (optionnel)
    error_log("Utilisateur ".$_SESSION['user_id']." s'est déconnecté");
    
    // Appeler la fonction de déconnexion
    logout();
    
    // Message de déconnexion réussie
    $_SESSION['logout_message'] = "Vous avez été déconnecté avec succès.";
} else {
    $_SESSION['logout_message'] = "Aucun utilisateur n'était connecté.";
}

// Redirection vers la page de login
header('Location: login.php');
exit();