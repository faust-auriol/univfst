<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Vérifie si on a cliqué sur "Voir les ressources" d'une matière
$matiereId = isset($_GET['matiere']) ? (int)$_GET['matiere'] : null;
try {
    if ($matiereId) {
        // Mode "Ressources d'une matière"
        $stmt = $pdo->prepare("
            SELECT r.id, r.titre, r.description, r.date_upload, r.fichier, r.type,
                   m.nom AS matiere_nom, m.code AS matiere_code,
                   p.nom AS parcours_nom
            FROM ressources r
            JOIN matieres m ON r.matiere_id = m.id
            JOIN parcours p ON m.parcours_id = p.id
            WHERE m.id = ?
            ORDER BY r.date_upload DESC
        ");
        $stmt->execute([$matiereId]);
        $ressources = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Récupère le nom de la matière pour l'affichage
        $matiere = $pdo->prepare("SELECT nom, code FROM matieres WHERE id = ?");
        $matiere->execute([$matiereId]);
        $matiere = $matiere->fetch();
    } else {
        // Mode normal (liste des parcours)
        $query = $pdo->query("
            SELECT p.id AS parcours_id, p.nom AS parcours_nom, p.description AS parcours_desc,
                   m.id AS matiere_id, m.nom AS matiere_nom, m.code AS matiere_code
            FROM parcours p
            LEFT JOIN matieres m ON p.id = m.parcours_id
            ORDER BY p.nom, m.nom
        ");

        $parcours = [];
        while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
            $parcoursId = $row['parcours_id'];

            if (!isset($parcours[$parcoursId])) {
                $parcours[$parcoursId] = [
                    'id' => $row['parcours_id'],
                    'nom' => $row['parcours_nom'],
                    'description' => $row['parcours_desc'],
                    'matieres' => []
                ];
            }

            if ($row['matiere_id']) {
                $parcours[$parcoursId]['matieres'][] = [
                    'id' => $row['matiere_id'],
                    'nom' => $row['matiere_nom'],
                    'code' => $row['matiere_code']
                ];
            }
        }
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $parcours = [];
    $ressources = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $matiereId ? 'Ressources - ' . $matiere['nom'] : 'Parcours - Univdoc' ?></title>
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
        .parcours-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .parcours-card {
            background: white;
            border-radius: 4px;
            padding: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .parcours-header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            margin: -15px -15px 15px -15px;
            border-radius: 4px 4px 0 0;
        }
        .matieres-list {
            display: grid;
            gap: 10px;
        }
        .matiere-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 4px;
        }
        .btn-view {
            background: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
        }
        /* Styles pour les ressources */
        .ressources-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
        }
        .ressource-card {
            background: white;
            border-radius: 4px;
            padding: 15px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .ressource-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .ressource-type {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            color: white;
        }
        .type-cours { background: #3498db; }
        .type-td { background: #2ecc71; }
        .type-examen { background: #e74c3c; }
        .type-autre { background: #9b59b6; }
        .btn-download {
            color: #3498db;
            text-decoration: none;
            font-size: 13px;
            margin-right: 10px;
        }
        .btn-view-pdf {
            color: #27ae60;
            text-decoration: none;
            font-size: 13px;
        }
        .pdf-viewer {
            width: 100%;
            height: 500px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            color: #3498db;
            text-decoration: none;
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
        <?php if ($matiereId): ?>
            <!-- Mode affichage des ressources -->
            <a href="parcours.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Retour aux parcours
            </a>

            <h1>Ressources pour <?= htmlspecialchars($matiere['nom']) ?> (<?= htmlspecialchars($matiere['code']) ?>)</h1>

            <?php if (empty($ressources)): ?>
                <p class="no-results">Aucune ressource disponible pour cette matière.</p>
            <?php else: ?>
                <div class="ressources-grid">
                    <?php foreach ($ressources as $r): ?>
                        <div class="ressource-card">
                            <div class="ressource-header">
                                <span class="ressource-type type-<?= $r['type'] ?>">
                                    <?= strtoupper($r['type']) ?>
                                </span>
                                <span><?= date('d/m/Y', strtotime($r['date_upload'])) ?></span>
                            </div>
                            <h3><?= htmlspecialchars($r['titre']) ?></h3>
                            <?php if (!empty($r['description'])): ?>
                                <p><?= htmlspecialchars($r['description']) ?></p>
                            <?php endif; ?>
                            <div>
                                <a href="download.php?id=<?= $r['id'] ?>" class="btn-download">
                                    <i class="fas fa-download"></i> Télécharger
                                </a>
                                <?php
                                $filePath = __DIR__ . '/' . $r['fichier'];
                                $fileExtension = pathinfo($r['fichier'], PATHINFO_EXTENSION);
                                if (file_exists($filePath) && strtolower($fileExtension) === 'pdf'):
                                ?>
                                    <a href="#" class="btn-view-pdf" onclick="togglePdfViewer('pdf-viewer-<?= $r['id'] ?>', '<?= $r['fichier'] ?>')">
                                        <i class="fas fa-file-pdf"></i> Voir le PDF
                                    </a>
                                    <iframe class="pdf-viewer" id="pdf-viewer-<?= $r['id'] ?>" src="<?= $r['fichier'] ?>"></iframe>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Mode normal (liste des parcours) -->
            <h1>Parcours de formation</h1>

            <?php if (empty($parcours)): ?>
                <p class="no-results">Aucun parcours disponible pour le moment.</p>
            <?php else: ?>
                <div class="parcours-grid">
                    <?php foreach ($parcours as $p): ?>
                        <div class="parcours-card">
                            <div class="parcours-header">
                                <h2><?= htmlspecialchars($p['nom']) ?></h2>
                            </div>
                            <div>
                                <?php if (!empty($p['description'])): ?>
                                    <p><?= htmlspecialchars($p['description']) ?></p>
                                <?php endif; ?>

                                <h3>Matières associées</h3>

                                <div class="matieres-list">
                                    <?php if (empty($p['matieres'])): ?>
                                        <p>Aucune matière disponible pour ce parcours</p>
                                    <?php else: ?>
                                        <?php foreach ($p['matieres'] as $m): ?>
                                            <div class="matiere-item">
                                                <div>
                                                    <span><?= htmlspecialchars($m['code']) ?></span>
                                                    <span><?= htmlspecialchars($m['nom']) ?></span>
                                                </div>
                                                <a href="parcours.php?matiere=<?= $m['id'] ?>" class="btn-view">
                                                    Voir les ressources
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</div>
<?php include 'footer.php'; ?>
<script>
    function togglePdfViewer(pdfViewerId, filePath) {
        const pdfViewer = document.getElementById(pdfViewerId);
        if (pdfViewer.style.display === 'block') {
            pdfViewer.style.display = 'none';
        } else {
            pdfViewer.style.display = 'block';
            pdfViewer.src = filePath + '#toolbar=0&navpanes=0';
        }
    }
</script>
</body>
</html>
