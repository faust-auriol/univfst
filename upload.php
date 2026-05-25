<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Récupérer les matières disponibles
$query = "SELECT m.id, m.nom, p.nom as parcours 
          FROM matieres m 
          JOIN parcours p ON m.parcours_id = p.id 
          ORDER BY p.nom, m.nom";
$stmt = $pdo->query($query);
$matieres = $stmt->fetchAll();

$error = '';
$success = '';

// Traitement du formulaire d'upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $type = $_POST['type'];
    $matiere_id = $_POST['matiere'];
    
    // Validation des champs
    if (empty($titre) {
        $error = 'Le titre est obligatoire';
    } elseif (empty($_FILES['fichier']['name'])) {
        $error = 'Veuillez sélectionner un fichier';
    } elseif (!in_array($type, ['cours', 'td', 'examen', 'autre'])) {
        $error = 'Type de document invalide';
    } else {
        // Traitement du fichier
        $file_name = $_FILES['fichier']['name'];
        $file_tmp = $_FILES['fichier']['tmp_name'];
        $file_size = $_FILES['fichier']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_ext = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt'];
        
        if (!in_array($file_ext, $allowed_ext)) {
            $error = 'Format de fichier non autorisé. Formats acceptés: ' . implode(', ', $allowed_ext);
        } elseif ($file_size > 5000000) { // 5MB max
            $error = 'Le fichier est trop volumineux (max 5MB)';
        } else {
            // Générer un nom de fichier unique
            $new_file_name = uniqid() . '.' . $file_ext;
            $upload_path = 'uploads/' . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $upload_path)) {
                // Enregistrer en base de données
                $query = "INSERT INTO ressources (titre, description, fichier, type, matiere_id, utilisateur_id) 
                          VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    $titre,
                    $description,
                    $new_file_name,
                    $type,
                    $matiere_id,
                    $_SESSION['user_id']
                ]);
                
                $success = 'Le document a été uploadé avec succès!';
            } else {
                $error = 'Une erreur est survenue lors de l\'upload du fichier';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload de document - SiteFac</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <h1>Uploader un nouveau document</h1>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form action="upload.php" method="post" enctype="multipart/form-data" class="upload-form">
            <div class="form-group">
                <label for="titre">Titre du document*</label>
                <input type="text" id="titre" name="titre" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>
            
            <div class="form-group">
                <label for="type">Type de document*</label>
                <select id="type" name="type" required>
                    <option value="cours">Cours</option>
                    <option value="td">Travaux Dirigés</option>
                    <option value="examen">Examen</option>
                    <option value="autre">Autre</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="matiere">Matière*</label>
                <select id="matiere" name="matiere" required>
                    <?php foreach ($matieres as $matiere): ?>
                        <option value="<?php echo $matiere['id']; ?>">
                            <?php echo htmlspecialchars($matiere['parcours'] . ' - ' . $matiere['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fichier">Fichier* (PDF, DOC, PPT, TXT - max 5MB)</label>
                <input type="file" id="fichier" name="fichier" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt" required>
            </div>
            
            <button type="submit" class="btn">Uploader</button>
        </form>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>