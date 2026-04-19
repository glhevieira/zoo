<?php
// 1. Démarrage de la session et connexion à la base
session_start();
require_once 'config.php';

// 2. Sécurité : si l'utilisateur n'est pas connecté, retour au login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

try {
    // 3. Récupération des compteurs (Statistiques)
    $nbAnimaux = $pdo->query("SELECT COUNT(*) FROM animaux")->fetchColumn();
    $nbEspeces = $pdo->query("SELECT COUNT(*) FROM especes")->fetchColumn();
    $nbPersonnel = $pdo->query("SELECT COUNT(*) FROM personnel")->fetchColumn();

    // 4. Récupération de la liste des animaux avec une jointure
    $sql = "SELECT a.id, a.nom_animal, a.sexe, a.photo, e.nom_espece 
            FROM animaux a 
            JOIN especes e ON a.id_espece = e.id 
            ORDER BY a.nom_animal ASC";
    $stmt = $pdo->query($sql);
    $animaux = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Erreur SQL : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo - Tableau de Bord</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard-body">

    <div class="dashboard-container">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.2); padding-bottom: 15px;">
            <h1 style="color: #fca311; margin: 0; font-size: 28px;">
                <i class="fas fa-paw"></i> Zoo Dashboard
            </h1>
            <p>Bonjour, <?= htmlspecialchars($_SESSION['nom']) ?> vous avez le role <?= htmlspecialchars($_SESSION['fonction']) ?></p>
            <nav>
                <a href="formulaire_animal.php" style="color: white; text-decoration: none; margin-left: 20px;">
                    <i class="fas fa-plus-circle"></i> Ajouter
                </a>
                <a href="recherche.php" style="color: white; text-decoration: none; margin-left: 20px;">
                    <i class="fas fa-search"></i> Rechercher
                </a>
                <?php if($_SESSION['fonction'] === 'Directeur'): ?>
                    <a href="liste_personnel.php" style="color: #fca311; text-decoration: none; margin-left: 20px;">
                        <i class="fas fa-users-cog"></i> Personnel
                    </a>
                <?php endif; ?>
                <a href="logout.php" style="color: #ff4d4d; text-decoration: none; margin-left: 20px; font-weight: bold;">
                    <i class="fas fa-power-off"></i> Quitter
                </a>
            </nav>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Animaux</h3>
                <p><?= $nbAnimaux ?></p>
            </div>
            <div class="stat-card">
                <h3>Espèces</h3>
                <p><?= $nbEspeces ?></p>
            </div>
            <div class="stat-card">
                <h3>Équipe</h3>
                <p><?= $nbPersonnel ?></p>
            </div>
        </div>

        <div class="table-area">
            <h2 style="color: #fca311; margin-bottom: 20px; text-transform: uppercase; font-size: 1.2em;">
                Gestion du Registre Animalier
            </h2>
            
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Nom de l'animal</th>
                        <th>Espèce</th>
                        <th>Sexe</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($animaux) > 0): ?>
                        <?php foreach ($animaux as $animal): ?>
                        <tr>
                            <td>
                                <img src="images/<?= !empty($animal['photo']) ? $animal['photo'] : 'default_animal.png' ?>" 
                                     alt="Photo" 
                                     style="width:50px; height:50px; border-radius:50%; object-fit:cover; border: 2px solid #fca311;">
                            </td>
                            <td><strong><?= htmlspecialchars($animal['nom_animal']) ?></strong></td>
                            <td><?= htmlspecialchars($animal['nom_espece']) ?></td>
                            <td>
                                <i class="fas <?= $animal['sexe'] == 'M' ? 'fa-mars' : 'fa-venus' ?>"></i>
                                <?= $animal['sexe'] == 'M' ? 'Mâle' : 'Femelle' ?>
                            </td>
                            <td style="text-align: center;">
                                <a href="modifier_animal.php?id=<?= $animal['id'] ?>" class="btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="supprimer_animal.php?id=<?= $animal['id'] ?>" 
                                   class="btn-delete" 
                                   style="margin-left: 15px;"
                                   onclick="return confirm('Voulez-vous vraiment retirer cet animal du registre ?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 30px; opacity: 0.6;">
                                Aucun animal enregistré pour le moment.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>