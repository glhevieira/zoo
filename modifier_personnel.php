<?php
session_start();
require_once 'config.php';

// 1. Sécurité : Seul le Directeur peut modifier
if (!isset($_SESSION['user_id']) || $_SESSION['fonction'] !== 'Directeur') {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: liste_personnel.php");
    exit();
}

// 2. Récupération des infos actuelles de l'employé
$stmt = $pdo->prepare("SELECT * FROM personnel WHERE id = ?");
$stmt->execute([$id]);
$employe = $stmt->fetch();

if (!$employe) {
    die("Employé introuvable.");
}

$message = "";

// 3. Traitement du formulaire après clic sur "Enregistrer"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom      = htmlspecialchars($_POST['nom']);
    $prenom   = htmlspecialchars($_POST['prenom']);
    $login    = htmlspecialchars($_POST['login']);
    $salaire  = floatval($_POST['salaire']);
    $fonction = $_POST['fonction'];
    $sexe     = $_POST['sexe'];

    // Gestion de la photo
    $nom_photo = $employe['photo']; // On garde l'ancienne par défaut
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $nom_photo = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], "images/" . $nom_photo);
    }

    try {
        // --- LA CORRECTION EST ICI ---
        // On définit la requête SQL d'abord
        $sql = "UPDATE personnel SET 
                nom = :nom, 
                prenom = :prenom, 
                login = :login, 
                salaire = :salaire, 
                fonction = :fonction, 
                sexe = :sexe, 
                photo = :photo 
                WHERE id = :id";
        
        // On prépare l'objet PDOStatement
        $stmtUpdate = $pdo->prepare($sql);
        
        // On exécute avec les données (SANS essayer de convertir l'objet en texte)
        $stmtUpdate->execute([
            ':nom'      => $nom,
            ':prenom'   => $prenom,
            ':login'    => $login,
            ':salaire'  => $salaire,
            ':fonction' => $fonction,
            ':sexe'     => $sexe,
            ':photo'    => $nom_photo,
            ':id'       => $id
        ]);

        header("Location: liste_personnel.php?msg=update_ok");
        exit();
    } catch (PDOException $e) {
        $message = "Erreur SQL : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Personnel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Modifier le profil de <?= htmlspecialchars($employe['prenom']) ?></h2>
        
        <?php if($message): ?>
            <p style="color: red; background: #fee; padding: 10px; border-radius: 5px;"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($employe['nom']) ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($employe['prenom']) ?>" required>
            </div>
            <div class="form-group">
                <label>Login :</label>
                <input type="text" name="login" value="<?= htmlspecialchars($employe['login']) ?>" required>
            </div>
            <div class="form-group">
                <label>Salaire :</label>
                <input type="number" step="0.01" name="salaire" value="<?= $employe['salaire'] ?>" required>
            </div>
            <div class="form-group">
                <label>Fonction :</label>
                <select name="fonction">
                    <option value="Employé" <?= $employe['fonction'] == 'Employé' ? 'selected' : '' ?>>Employé</option>
                    <option value="Directeur" <?= $employe['fonction'] == 'Directeur' ? 'selected' : '' ?>>Directeur</option>
                </select>
            </div>
            <div class="form-group">
                <label>Sexe :</label>
                <select name="sexe">
                    <option value="H" <?= $employe['sexe'] == 'H' ? 'selected' : '' ?>>Homme</option>
                    <option value="F" <?= $employe['sexe'] == 'F' ? 'selected' : '' ?>>Femme</option>
                </select>
            </div>
            <div class="form-group">
                <label>Changer la photo :</label>
                <input type="file" name="photo" accept="image/*">
                <p>Actuelle : <br>
                <img src="images/<?= !empty($employe['photo']) ? $employe['photo'] : 'default_user.png' ?>" width="80" style="margin-top:10px; border-radius: 10px;">
                </p>
            </div>
            
            <button type="submit" style="background:#4a6741; color:white; border:none; padding:12px; width:100%; cursor:pointer; border-radius:5px; font-weight:bold;">
                ENREGISTRER LES MODIFICATIONS
            </button>
            <br><br>
            <a href="liste_personnel.php" style="display:block; text-align:center; color: #666;">Annuler et revenir</a>
        </form>
    </div>
</body>
</html>