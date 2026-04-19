<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: dashboard.php"); exit(); }

// 1. Récupération des données de l'animal
$stmt = $pdo->prepare("SELECT * FROM animaux WHERE id = ?");
$stmt->execute([$id]);
$animal = $stmt->fetch();

if (!$animal) { die("Animal introuvable."); }

// 2. Traitement de la mise à jour
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom_animal']);
    $espece = intval($_POST['id_espece']);
    $sexe = $_POST['sexe'];
    // On garde l'ancienne photo si on ne gère pas l'upload ici
    $photo = $animal['photo']; 
    
    $sql = "UPDATE animaux SET nom_animal = ?, id_espece = ?, sexe = ?, photo = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$nom, $espece, $sexe, $photo, $id]);
    
    header("Location: dashboard.php?msg=update_ok");
    exit();
}

$especes = $pdo->query("SELECT * FROM especes ORDER BY nom_espece ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier <?= htmlspecialchars($animal['nom_animal']) ?></title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="modifier-animal-body">

    <div class="form-glass-container" style="margin-top: 50px;">
        <h1><i class="fas fa-edit"></i> Modifier l'animal</h1>
        
        <form method="POST">
            <label><i class="fas fa-signature"></i> Nom de l'animal :</label>
            <input type="text" name="nom_animal" value="<?= htmlspecialchars($animal['nom_animal']) ?>" required>

            <label><i class="fas fa-dna"></i> Espèce :</label>
            <select name="id_espece">
                <?php foreach($especes as $e): ?>
                    <option value="<?= $e['id'] ?>" <?= $e['id'] == $animal['id_espece'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($e['nom_espece']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label><i class="fas fa-venus-mars"></i> Sexe :</label>
            <select name="sexe">
                <option value="M" <?= $animal['sexe'] == 'M' ? 'selected' : '' ?>>Mâle</option>
                <option value="F" <?= $animal['sexe'] == 'F' ? 'selected' : '' ?>>Femelle</option>
            </select>

            <label><i class="fas fa-image"></i> Photo (Nom du fichier) :</label>
            <input type="text" name="photo" value="<?= htmlspecialchars($animal['photo']) ?>">

            <div style="text-align: center; margin-bottom: 20px;">
                <p style="color: #fca311; font-size: 0.9em;">Aperçu actuel :</p>
                <img src="images/<?= !empty($animal['photo']) ? $animal['photo'] : 'default_animal.png' ?>" 
                     style="width: 120px; height: 120px; border-radius: 15px; object-fit: cover; border: 2px solid #fca311;">
            </div>

            <button type="submit" class="btn-submit-zoo">METTRE À JOUR</button>
            
            <a href="dashboard.php" style="display: block; text-align: center; margin-top: 15px; color: white; text-decoration: none; opacity: 0.8;">
                <i class="fas fa-arrow-left"></i> Retour au Dashboard
            </a>
        </form>
    </div>

</body>
</html>