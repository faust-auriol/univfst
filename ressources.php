
<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Fonction pour tronquer la description
function truncateDescription($text, $length) {
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length) . '...';
    }
    return $text;
}

// Récupération des paramètres de filtrage
$parcoursId = isset($_GET['parcours']) ? (int)$_GET['parcours'] : null;
$typeRessource = isset($_GET['type']) ? $_GET['type'] : null;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : null;

try {
    // Requête de base
    $sql = "SELECT r.id, r.titre, r.description, r.date_upload, r.fichier, r.type,
                   m.nom AS matiere, p.nom AS parcours, p.id AS parcours_id
            FROM ressources r
            JOIN matieres m ON r.matiere_id = m.id
            JOIN parcours p ON m.parcours_id = p.id
            WHERE 1=1";
    
    $params = [];
    
    // Filtres
    if ($parcoursId) {
        $sql .= " AND p.id = ?";
        $params[] = $parcoursId;
    }
    
    if ($typeRessource && in_array($typeRessource, ['cours', 'td', 'examen', 'autre'])) {
        $sql .= " AND r.type = ?";
        $params[] = $typeRessource;
    }
    
    if ($searchQuery) {
        $sql .= " AND (r.titre LIKE ? OR r.description LIKE ? OR m.nom LIKE ?)";
        $searchParam = "%$searchQuery%";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $params[] = $searchParam;
    }
    
    $sql .= " ORDER BY r.date_upload DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $ressources = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $parcours = $pdo->query("SELECT id, nom FROM parcours ORDER BY nom")->fetchAll();
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $ressources = [];
    $parcours = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ressources - UNIVFST</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .mdl-layout__content {
            width: 100%;
            display: block;
            text-align: -webkit-center;
            -ms-flex: 0 1 auto;
            display: inline-block;
            overflow-y: auto;
            overflow-x: hidden;
            -webkit-box-flex: 1;
            -webkit-flex-grow: 1;
            -ms-flex-positive: 1;
            flex-grow: 1;
            z-index: 1;
            -webkit-overflow-scrolling: touch;
        }

        main {
            display: block;
            overflow-y: hidden;
        }

        * {
            -webkit-box-sizing: border-box;
            -moz-box-sizing: border-box;
            box-sizing: border-box;
        }

        body {
            font-family: "Ubuntu", "Helvetica Neue", Helvetica, Arial, sans-serif;
            font-size: 14px;
            line-height: 1.42857143;
            color: #333;
            background-color: #f1f4f5;
            font-weight: 300;
            margin: 0;
            padding: 0;
        }

        /* Styles supplémentaires pour adapter le design */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .filters {
            background: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .filter-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 400;
        }

        select, input[type="text"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .resource-card {
            background: white;
            border-radius: 4px;
            padding: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .resource-type {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            color: white;
            margin-right: 5px;
        }

        .type-cours { background: #3498db; }
        .type-td { background: #2ecc71; }
        .type-examen { background: #e74c3c; }
        .type-autre { background: #9b59b6; }

        .resource-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            font-size: 13px;
            color: #666;
        }

        .no-results {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="mdl-layout__content">
    <main class="container">
        <h1>Ressources pédagogiques</h1>

        <section class="filters">
            <form method="get" action="ressources.php">
                <div class="filter-group">
                    <label for="parcours">Filtrer par parcours :</label>
                    <select name="parcours" id="parcours">
                        <option value="">Tous les parcours</option>
                        <?php foreach ($parcours as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $p['id'] == $parcoursId ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nom']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="type">Filtrer par type :</label>
                    <select name="type" id="type">
                        <option value="">Tous les types</option>
                        <option value="cours" <?= $typeRessource == 'cours' ? 'selected' : '' ?>>Cours</option>
                        <option value="td" <?= $typeRessource == 'td' ? 'selected' : '' ?>>Travaux Dirigés</option>
                        <option value="examen" <?= $typeRessource == 'examen' ? 'selected' : '' ?>>Examens</option>
                        <option value="autre" <?= $typeRessource == 'autre' ? 'selected' : '' ?>>Autres</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="search">Rechercher :</label>
                    <input type="text" name="q" id="search" value="<?= htmlspecialchars($searchQuery ?? '') ?>" placeholder="Titre, description...">
                </div>

                <button type="submit" class="btn">Appliquer les filtres</button>
                <?php if ($parcoursId || $typeRessource || $searchQuery): ?>
                    <a href="ressources.php" class="btn">Réinitialiser</a>
                <?php endif; ?>
            </form>
        </section>

        <section>
            <?php if (empty($ressources)): ?>
                <p class="no-results">Aucune ressource trouvée avec ces critères.</p>
            <?php else: ?>
                <div class="resources-grid">
                    <?php foreach ($ressources as $r): ?>
                        <div class="resource-card">
                            <div>
                                <span class="resource-type type-<?= $r['type'] ?>">
                                    <?= strtoupper($r['type']) ?>
                                </span>
                                <span><?= htmlspecialchars($r['matiere']) ?></span>
                                <span><?= htmlspecialchars($r['parcours']) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($r['titre']) ?></h3>
                            <?php if (!empty($r['description'])): ?>
                                <p><?= htmlspecialchars(truncateDescription($r['description'], 200)) ?></p>
                            <?php endif; ?>
                            <div class="resource-footer">
                                <span>
                                    <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($r['date_upload'])) ?>
                                </span>
                                <a href="download.php?id=<?= $r['id'] ?>">
                                    <i class="fas fa-download"></i> Télécharger
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>

<?php include 'footer.php'; ?>
</body>
</html>