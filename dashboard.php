<?php
define('IN_UNIVDOC', true);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';

// Récupérer les parcours pour les listes déroulantes
$parcours_query = $pdo->query("SELECT * FROM parcours ORDER BY nom");
$parcours = $parcours_query->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les matières pour les listes déroulantes
$matieres_query = $pdo->query("SELECT m.*, p.nom as parcours_nom
                              FROM matieres m
                              LEFT JOIN parcours p ON m.parcours_id = p.id
                              ORDER BY p.nom, m.nom");
$matieres = $matieres_query->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les ressources pour les listes déroulantes
$ressources_query = $pdo->query("SELECT r.*, m.nom as matiere_nom, p.nom as parcours_nom
                                FROM ressources r
                                LEFT JOIN matieres m ON r.matiere_id = m.id
                                LEFT JOIN parcours p ON m.parcours_id = p.id
                                ORDER BY r.date_upload DESC");
$ressources = $ressources_query->fetchAll(PDO::FETCH_ASSOC);

// Traitement de l'ajout d'une matière
$message_matiere = $erreur_matiere = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_matiere'])) {
    $parcours_id = $_POST['parcours_id'];
    $nom = trim($_POST['nom']);
    $code = trim($_POST['code']);

    if (!empty($parcours_id) && !empty($nom) && !empty($code)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO matieres (parcours_id, nom, code) VALUES (?, ?, ?)");
            $stmt->execute([$parcours_id, $nom, $code]);
            $message_matiere = "Matière ajoutée avec succès!";
            header("Refresh:0");
        } catch (PDOException $e) {
            $erreur_matiere = "Erreur lors de l'ajout: " . $e->getMessage();
        }
    } else {
        $erreur_matiere = "Tous les champs sont obligatoires!";
    }
}

// Traitement de la modification d'une matière
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_matiere'])) {
    $matiere_id = $_POST['edit_matiere_id'];
    $parcours_id = $_POST['parcours_id'];
    $nom = trim($_POST['nom']);
    $code = trim($_POST['code']);

    if (!empty($parcours_id) && !empty($nom) && !empty($code)) {
        try {
            $stmt = $pdo->prepare("UPDATE matieres SET parcours_id = ?, nom = ?, code = ? WHERE id = ?");
            $stmt->execute([$parcours_id, $nom, $code, $matiere_id]);
            $message_matiere = "Matière modifiée avec succès!";
            header("Refresh:0");
        } catch (PDOException $e) {
            $erreur_matiere = "Erreur lors de la modification: " . $e->getMessage();
        }
    } else {
        $erreur_matiere = "Tous les champs sont obligatoires!";
    }
}

// Traitement de la suppression d'une matière
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_matiere'])) {
    $matiere_id = $_POST['matiere_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM matieres WHERE id = ?");
        $stmt->execute([$matiere_id]);
        $message_matiere = "Matière supprimée avec succès!";
        header("Refresh:0");
    } catch (PDOException $e) {
        $erreur_matiere = "Erreur lors de la suppression: " . $e->getMessage();
    }
}

// Traitement de l'ajout d'une ressource
$message_ressource = $erreur_ressource = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter_ressource'])) {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $fichier = "";
    $type = $_POST['type'];
    $matiere_id = $_POST['matiere_id'];

    if (!empty($titre) && !empty($description) && !empty($type) && !empty($matiere_id)) {
        try {
            if (!empty($_FILES['fichier']['name'])) {
                $dossier_upload = "uploads/";
                if (!is_dir($dossier_upload)) {
                    mkdir($dossier_upload, 0777, true);
                }

                $nom_fichier = uniqid() . "_" . basename($_FILES['fichier']['name']);
                $chemin_fichier = $dossier_upload . $nom_fichier;

                if (move_uploaded_file($_FILES['fichier']['tmp_name'], $chemin_fichier)) {
                    $fichier = $chemin_fichier;
                } else {
                    $erreur_ressource = "Erreur lors de l'upload du fichier";
                }
            }

            if (empty($erreur_ressource)) {
                $stmt = $pdo->prepare("INSERT INTO ressources
                                      (titre, description, fichier, type, matiere_id, date_upload)
                                      VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$titre, $description, $fichier, $type, $matiere_id]);
                $message_ressource = "Ressource ajoutée avec succès!";
                header("Refresh:0");
            }
        } catch (PDOException $e) {
            $erreur_ressource = "Erreur lors de l'ajout: " . $e->getMessage();
        }
    } else {
        $erreur_ressource = "Tous les champs sont obligatoires!";
    }
}

// Traitement de la modification d'une ressource
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_ressource'])) {
    $ressource_id = $_POST['edit_ressource_id'];
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $type = $_POST['type'];
    $matiere_id = $_POST['matiere_id'];
    $fichier = $_POST['fichier_existant'];

    if (!empty($titre) && !empty($description) && !empty($type) && !empty($matiere_id)) {
        try {
            if (!empty($_FILES['fichier']['name'])) {
                $dossier_upload = "uploads/";
                if (!is_dir($dossier_upload)) {
                    mkdir($dossier_upload, 0777, true);
                }

                $nom_fichier = uniqid() . "_" . basename($_FILES['fichier']['name']);
                $chemin_fichier = $dossier_upload . $nom_fichier;

                if (move_uploaded_file($_FILES['fichier']['tmp_name'], $chemin_fichier)) {
                    $fichier = $chemin_fichier;
                } else {
                    $erreur_ressource = "Erreur lors de l'upload du fichier";
                }
            }

            if (empty($erreur_ressource)) {
                $stmt = $pdo->prepare("UPDATE ressources
                                      SET titre = ?, description = ?, fichier = ?, type = ?, matiere_id = ?
                                      WHERE id = ?");
                $stmt->execute([$titre, $description, $fichier, $type, $matiere_id, $ressource_id]);
                $message_ressource = "Ressource modifiée avec succès!";
                header("Refresh:0");
            }
        } catch (PDOException $e) {
            $erreur_ressource = "Erreur lors de la modification: " . $e->getMessage();
        }
    } else {
        $erreur_ressource = "Tous les champs sont obligatoires!";
    }
}

// Traitement de la suppression d'une ressource
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_ressource'])) {
    $ressource_id = $_POST['ressource_id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM ressources WHERE id = ?");
        $stmt->execute([$ressource_id]);
        $message_ressource = "Ressource supprimée avec succès!";
        header("Refresh:0");
    } catch (PDOException $e) {
        $erreur_ressource = "Erreur lors de la suppression: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Univdoc</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7f9;
            color: #333;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
        }

        .logo {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid #3c546c;
            margin-bottom: 20px;
        }

        .logo h2 {
            font-size: 1.5rem;
        }

        .menu {
            list-style: none;
        }

        .menu-item {
            padding: 15px 20px;
            cursor: pointer;
            transition: background 0.3s;
            display: flex;
            align-items: center;
        }

        .menu-item:hover {
            background: #34495e;
        }

        .menu-item.active {
            background: #3498db;
        }

        .menu-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }

        /* Content Sections */
        .content-section {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .content-section.active {
            display: block;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .table tr:hover {
            background-color: #f8f9fa;
        }

        .action-btn {
            padding: 6px 12px;
            margin-right: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        /* Alert */
        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            width: 500px;
            max-width: 90%;
            animation: fadeIn 0.3s;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .sidebar .logo h2, .sidebar .menu-item span {
                display: none;
            }

            .sidebar .menu-item {
                justify-content: center;
            }

            .sidebar .menu-item i {
                margin-right: 0;
                font-size: 1.5rem;
            }

            .main-content {
                margin-left: 70px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <h2>Univdoc Admin</h2>
            </div>
            <ul class="menu">
                <li class="menu-item active" data-target="dashboard">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Tableau de bord</span>
                </li>
                <li class="menu-item" data-target="matieres">
                    <i class="fas fa-book"></i>
                    <span>Matieres</span>
                </li>
                <li class="menu-item" data-target="ressources">
                    <i class="fas fa-file-alt"></i>
                    <span>Ressources</span>
                </li>
                <li class="menu-item">
                    <a href="login.php?logout=true" style="color: white; text-decoration: none;">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Déconnexion</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Administration Univdoc</h1>
                <div class="user-info">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=3498db&color=fff" alt="User">
                    <span><?php echo $_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']; ?></span>
                </div>
            </div>
            <!-- Dashboard Section -->
            <div class="content-section active" id="dashboard">
                <h2 class="section-title">Tableau de bord</h2>
                <div class="stats">
                    <div style="display: flex; gap: 20px; margin-bottom: 30px;">
                        <div style="flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <h3>Matieres</h3>
                            <p style="font-size: 2rem; color: #3498db;"><?php echo count($matieres); ?></p>
                        </div>
                        <div style="flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            <h3>Parcours</h3>
                            <p style="font-size: 2rem; color: #3498db;"><?php echo count($parcours); ?></p>
                        </div>
                    </div>
                </div>

                <h3 style="margin: 20px 0;">Dernières matières ajoutées</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Code</th>
                            <th>Parcours</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent_matieres = array_slice($matieres, -3, 3);
                        foreach ($recent_matieres as $matiere):
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($matiere['nom']); ?></td>
                            <td><?php echo htmlspecialchars($matiere['code']); ?></td>
                            <td><?php echo htmlspecialchars($matiere['parcours_nom']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Matieres Section -->
            <div class="content-section" id="matieres">
                <h2 class="section-title">Gestion des Matières</h2>

                <?php if (!empty($message_matiere)): ?>
                    <div class="alert alert-success"><?php echo $message_matiere; ?></div>
                <?php endif; ?>

                <?php if (!empty($erreur_matiere)): ?>
                    <div class="alert alert-error"><?php echo $erreur_matiere; ?></div>
                <?php endif; ?>

                <form method="post" id="matiereForm">
                    <div class="form-group">
                        <label for="parcours_id">Parcours</label>
                        <select class="form-control" id="parcours_id" name="parcours_id" required>
                            <option value="">Sélectionner un parcours</option>
                            <?php foreach ($parcours as $p): ?>
                            <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nom']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nom">Nom de la matière</label>
                        <input type="text" class="form-control" id="nom" name="nom" required>
                    </div>

                    <div class="form-group">
                        <label for="code">Code de la matière</label>
                        <input type="text" class="form-control" id="code" name="code" required>
                    </div>

                    <button type="submit" name="ajouter_matiere" class="btn btn-primary">Ajouter la matière</button>
                </form>

                <h3 style="margin: 30px 0 15px 0;">Liste des matières</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Code</th>
                            <th>Parcours</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matieres as $matiere): ?>
                        <tr>
                            <td><?php echo $matiere['id']; ?></td>
                            <td><?php echo htmlspecialchars($matiere['nom']); ?></td>
                            <td><?php echo htmlspecialchars($matiere['code']); ?></td>
                            <td><?php echo htmlspecialchars($matiere['parcours_nom']); ?></td>
                            <td>
                                <button class="action-btn btn-edit" onclick="openEditMatiereModal(<?php echo $matiere['id']; ?>, '<?php echo htmlspecialchars($matiere['nom'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($matiere['code'], ENT_QUOTES); ?>', <?php echo $matiere['parcours_id']; ?>)">Modifier</button>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="matiere_id" value="<?php echo $matiere['id']; ?>">
                                    <button type="submit" name="supprimer_matiere" class="action-btn btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer cette matière ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Ressources Section -->
            <div class="content-section" id="ressources">
                <h2 class="section-title">Gestion des Ressources</h2>

                <?php if (!empty($message_ressource)): ?>
                    <div class="alert alert-success"><?php echo $message_ressource; ?></div>
                <?php endif; ?>

                <?php if (!empty($erreur_ressource)): ?>
                    <div class="alert alert-error"><?php echo $erreur_ressource; ?></div>
                <?php endif; ?>

                <form method="post" enctype="multipart/form-data" id="ressourceForm">
                    <div class="form-group">
                        <label for="titre">Titre de la ressource</label>
                        <input type="text" class="form-control" id="titre" name="titre" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="type">Type de ressource</label>
                        <select class="form-control" id="type" name="type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="cours">Cours</option>
                            <option value="td">TD</option>
                            <option value="examen">Examen</option>
                            <option value="autre">Autre</option>
                            <option value="BGR">BGR</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="matiere_id">Matière</label>
                        <select class="form-control" id="matiere_id" name="matiere_id" required>
                            <option value="">Sélectionner une matière</option>
                            <?php foreach ($matieres as $matiere): ?>
                            <option value="<?php echo $matiere['id']; ?>">
                                <?php echo htmlspecialchars($matiere['parcours_nom'] . ' - ' . $matiere['nom']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fichier">Fichier</label>
                        <input type="file" class="form-control" id="fichier" name="fichier" required>
                    </div>

                    <button type="submit" name="ajouter_ressource" class="btn btn-primary">Ajouter la ressource</button>
                </form>

                <h3 style="margin: 30px 0 15px 0;">Liste des ressources</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Type</th>
                            <th>Matière</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ressources as $ressource): ?>
                        <tr>
                            <td><?php echo $ressource['id']; ?></td>
                            <td><?php echo htmlspecialchars($ressource['titre']); ?></td>
                            <td><?php echo htmlspecialchars($ressource['type']); ?></td>
                            <td><?php echo htmlspecialchars($ressource['matiere_nom']); ?></td>
                            <td>
                                <button class="action-btn btn-edit" onclick="openEditRessourceModal(
                                    <?php echo $ressource['id']; ?>,
                                    '<?php echo htmlspecialchars($ressource['titre'], ENT_QUOTES); ?>',
                                    '<?php echo htmlspecialchars($ressource['description'], ENT_QUOTES); ?>',
                                    '<?php echo htmlspecialchars($ressource['type'], ENT_QUOTES); ?>',
                                    <?php echo $ressource['matiere_id']; ?>,
                                    '<?php echo htmlspecialchars($ressource['fichier'], ENT_QUOTES); ?>'
                                )">Modifier</button>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="ressource_id" value="<?php echo $ressource['id']; ?>">
                                    <button type="submit" name="supprimer_ressource" class="action-btn btn-delete" onclick="return confirm('Voulez-vous vraiment supprimer cette ressource ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal pour modifier une matière -->
    <div id="editMatiereModal" class="modal">
        <div class="modal-content">
            <h3>Modifier la matière</h3>
            <form method="post">
                <input type="hidden" name="edit_matiere_id" id="edit_matiere_id">
                <div class="form-group">
                    <label for="edit_parcours_id">Parcours</label>
                    <select class="form-control" id="edit_parcours_id" name="parcours_id" required>
                        <option value="">Sélectionner un parcours</option>
                        <?php foreach ($parcours as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_nom">Nom de la matière</label>
                    <input type="text" class="form-control" id="edit_nom" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="edit_code">Code de la matière</label>
                    <input type="text" class="form-control" id="edit_code" name="code" required>
                </div>
                <button type="submit" name="modifier_matiere" class="btn btn-primary">Enregistrer</button>
                <button type="button" class="btn" onclick="document.getElementById('editMatiereModal').style.display='none'">Annuler</button>
            </form>
        </div>
    </div>

    <!-- Modal pour modifier une ressource -->
    <div id="editRessourceModal" class="modal">
        <div class="modal-content">
            <h3>Modifier la ressource</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="edit_ressource_id" id="edit_ressource_id">
                <input type="hidden" name="fichier_existant" id="edit_fichier_existant">
                <div class="form-group">
                    <label for="edit_titre">Titre de la ressource</label>
                    <input type="text" class="form-control" id="edit_titre" name="titre" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description</label>
                    <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_type">Type de ressource</label>
                    <select class="form-control" id="edit_type" name="type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="cours">Cours</option>
                        <option value="td">TD</option>
                        <option value="examen">Examen</option>
                        <option value="autre">Autre</option>
                        <option value="BGR">BGR</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_matiere_id">Matière</label>
                    <select class="form-control" id="edit_matiere_id" name="matiere_id" required>
                        <option value="">Sélectionner une matière</option>
                        <?php foreach ($matieres as $matiere): ?>
                        <option value="<?php echo $matiere['id']; ?>">
                            <?php echo htmlspecialchars($matiere['parcours_nom'] . ' - ' . $matiere['nom']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_fichier">Fichier (laisser vide pour garder l'actuel)</label>
                    <input type="file" class="form-control" id="edit_fichier" name="fichier">
                </div>
                <button type="submit" name="modifier_ressource" class="btn btn-primary">Enregistrer</button>
                <button type="button" class="btn" onclick="document.getElementById('editRessourceModal').style.display='none'">Annuler</button>
            </form>
        </div>
    </div>

    <script>
        // Navigation entre les sections
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                const target = this.getAttribute('data-target');

                if (target) {
                    document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                    document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));

                    this.classList.add('active');
                    document.getElementById(target).classList.add('active');
                }
            });
        });

        // Ouvrir le modal de modification de matière
        function openEditMatiereModal(id, nom, code, parcours_id) {
            document.getElementById('edit_matiere_id').value = id;
            document.getElementById('edit_nom').value = nom;
            document.getElementById('edit_code').value = code;
            document.getElementById('edit_parcours_id').value = parcours_id;
            document.getElementById('editMatiereModal').style.display = 'flex';
        }

        // Ouvrir le modal de modification de ressource
        function openEditRessourceModal(id, titre, description, type, matiere_id, fichier) {
            document.getElementById('edit_ressource_id').value = id;
            document.getElementById('edit_titre').value = titre;
            document.getElementById('edit_description').value = description;
            document.getElementById('edit_type').value = type;
            document.getElementById('edit_matiere_id').value = matiere_id;
            document.getElementById('edit_fichier_existant').value = fichier;
            document.getElementById('editRessourceModal').style.display = 'flex';
        }
    </script>
</body>
</html>
