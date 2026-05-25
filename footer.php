<?php defined('IN_UNIVDOC') or die('Accès interdit'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Footer - Univdoc</title>
    <style>
        :root {
            --footer-bg: #2c3e50;
            --footer-text: #ecf0f1;
            --footer-link-hover: #3498db;
            --footer-border: rgba(255, 255, 255, 0.1);
        }
        
        .site-footer {
            background-color: var(--footer-bg);
            color: var(--footer-text);
            padding: 2rem 0 0;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .footer-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
            box-sizing: border-box;
        }
        
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .footer-section {
            flex: 1;
            min-width: 200px;
            padding: 0 10px;
        }
        
        .footer-section h3 {
            color: var(--footer-link-hover);
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .footer-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-section li {
            margin-bottom: 0.5rem;
        }
        
        .footer-section a {
            color: var(--footer-text);
            text-decoration: none;
            transition: color 0.3s;
            display: inline-block;
            padding: 2px 0;
        }
        
        .footer-section a:hover {
            color: var(--footer-link-hover);
        }
        
        .footer-bottom {
            text-align: center;
            padding: 1rem 15px;
            border-top: 1px solid var(--footer-border);
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        
        /* Responsive Mobile */
        @media (max-width: 768px) {
            .site-footer {
                padding: 1.5rem 0 0;
            }
            
            .footer-content {
                flex-direction: column;
                gap: 1.5rem;
                margin-bottom: 1.5rem;
            }
            
            .footer-section {
                min-width: 100%;
                padding: 0;
            }
            
            .footer-section h3 {
                margin-bottom: 0.8rem;
            }
            
            .footer-bottom {
                padding: 1rem 15px;
            }
        }
        
        @media (max-width: 480px) {
            .footer-container {
                padding: 0 10px;
            }
            
            .footer-section {
                margin-bottom: 1rem;
            }
            
            .footer-section h3 {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>UNIVFST</h3>
                <p>Plateforme de partage de ressources pédagogiques pour la Faculté des Sciences et Techniques.</p>
            </div>
            
            <div class="footer-section">
                <h3>Liens rapides</h3>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="parcours.php">Parcours</a></li>
                    <li><a href="ressources.php">Ressources</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p>Email: l3info@gmail.com</p>
                <p>Téléphone: +242 069085824</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>Ce site a été developpé par les étudiants de licence 3 du parcours informatique 2024-2025 de la FST de l'université MARIEN NGOUABI </p>
        </div>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>