<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Gestion du routage AVANT tout affichage
$actual_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($actual_path === '/parcours') {
    require 'parcours.php';
    exit; // Important pour stopper l'exécution
} elseif (strpos($actual_path, '/matiere/') === 0) {
    $id = str_replace('/matiere/', '', $actual_path);
    $_GET['matiere'] = $id;
    require 'parcours.php';
    exit;
}

// Si on arrive ici, c'est la page d'accueil
try {
    $query_parcours = $pdo->query("SELECT id, nom, description FROM parcours ORDER BY nom");
    $parcours = $query_parcours->fetchAll(PDO::FETCH_ASSOC);
    
    $query_ressources = $pdo->prepare("
        SELECT r.id, r.titre, r.description, r.date_upload, r.fichier, 
           m.nom AS matiere, p.nom AS parcours 
        FROM ressources r
        JOIN matieres m ON r.matiere_id = m.id
        JOIN parcours p ON m.parcours_id = p.id
        ORDER BY r.date_upload DESC 
        LIMIT 4
    ");
    $query_ressources->execute();
    $ressources = $query_ressources->fetchAll();
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $parcours = [];
    $ressources = [];
}

// Fonction helper pour tronquer les descriptions
function truncateDescription($text, $length) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="description" content="Plateforme de ressources pédagogiques pour la Faculté des Sciences et Techniques">
    <title>Univfst - Faculté des Sciences et Techniques</title>
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --text-color: #333;
            --light-bg: #f9f9f9;
            --card-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Roboto, -apple-system, sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background-color: #fff;
            -webkit-text-size-adjust: 100%;
        }
        
        .container {
            width: 95%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 0;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 60px 15px 40px;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }
        
        .hero-subtitle {
            font-size: 1rem;
            margin-bottom: 25px;
        }
        
        .hero-actions {
            padding: 0 15px;
            max-width: 100%;
            text-align: center;
        }
        
        .btn {
            display: inline-block;
            background: var(--accent-color);
            color: white;
            padding: 12px 25px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 1rem;
            width: auto;
            max-width: 100%;
            box-sizing: border-box;
        }
        
        .btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        /* Sections */
        .section {
            padding: 30px 0;
        }
        
        .section-title {
            font-size: 1.5rem;
            margin-bottom: 25px;
            text-align: center;
            color: var(--secondary-color);
        }
        
        /* Grid des parcours */
        .parcours-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-top: 20px;
        }
        
        @media (min-width: 600px) {
            .parcours-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 900px) {
            .parcours-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        .parcours-card {
            background: var(--light-bg);
            border-radius: 8px;
            padding: 15px;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease;
        }
        
        .parcours-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .parcours-card p {
            font-size: 0.9rem;
            margin-bottom: 15px;
            color: #666;
        }
        
        .btn-small {
            padding: 8px 15px;
            font-size: 0.9rem;
        }
        
        /* Responsive Mobile */
        @media (max-width: 480px) {
            .hero {
                padding: 40px 15px 30px;
            }
            
            .hero h1 {
                font-size: 1.5rem;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 0.9rem;
                width: 100%;
            }
            
            .section {
                padding: 20px 0;
            }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="hero" aria-labelledby="main-heading">
            <div class="container">
                <h1 id="main-heading">Ressources pédagogiques de la Faculté des Sciences et Techniques</h1>
               <!-- <p class="hero-subtitle">Accédez à des cours, TD et examens validés pour tous les parcours</p>-->
                <div class="hero-actions">
                    <a href="parcours.php" class="btn btn-primary">Explorer les ressources</a>
                </div>
            </div>
            <p>Accédez à des cours, TD et examens validés pour tous les parcours</p>
        </section>

        <section class="section parcours" aria-labelledby="parcours-heading">
            <div class="container">
                <h2 id="parcours-heading" class="section-title">Parcours disponibles</h2>
                
                <?php if (empty($parcours)): ?>
                    <p class="no-data">Aucun parcours disponible pour le moment.</p>
                <?php else: ?>
                    <div class="parcours-grid">
                        <?php foreach ($parcours as $p): ?>
                            <div class="parcours-card">
                                <div class="card-body">
                                    <h3><?= htmlspecialchars($p['nom']) ?></h3>
                                    <?php if (!empty($p['description'])): ?>
                                        <p><?= htmlspecialchars(truncateDescription($p['description'], 100)) ?></p>
                                    <?php endif; ?>
                                    <a href="parcours.php?parcours=<?= (int)$p['id'] ?>" class="btn btn-small">
                                        Voir les documents
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (window.innerWidth < 768) {
                document.documentElement.style.fontSize = '15px';
            }
        });
    </script>
</body>
</html>