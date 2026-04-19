<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$resultats = [];
$search = "";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = htmlspecialchars($_GET['search']);
    $sql = "SELECT a.*, e.nom_espece 
            FROM animaux a 
            JOIN especes e ON a.id_espece = e.id 
            WHERE a.nom_animal LIKE :search 
            ORDER BY a.nom_animal ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':search' => "%$search%"]);
    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rechercher un animal - Zoo</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="recherche-body">

    <div class="recherche-container">
        <div style="margin-bottom: 20px;">
            <a href="dashboard.php" style="color: #fca311; text-decoration: none; font-weight: bold;">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
        </div>

        <h1 style="color: #fca311; text-align: center;"><i class="fas fa-search"></i> Rechercher un Animal</h1>

        <form action="" method="GET" class="search-form-container">
            <input type="text" name="search" class="search-input-custom" 
                   placeholder="Entrez le nom d'un animal (ex: Simba...)" 
                   value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="btn-search-custom">Chercher</button>
        </form>

        <div class="results-area">
            <?php if (isset($_GET['search'])): ?>
                <?php if (count($resultats) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nom de l'animal</th>
                                <th>Espèce</th>
                                <th>Sexe</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultats as $animal): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($animal['nom_animal']) ?></strong></td>
                                <td><?= htmlspecialchars($animal['nom_espece']) ?></td>
                                <td><?= $animal['sexe'] == 'M' ? 'Mâle' : 'Femelle' ?></td>
                                <td style="text-align: center;">
                                    <a href="modifier_animal.php?id=<?= $animal['id'] ?>" style="color: #fca311; margin-right:15px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="supprimer_animal.php?id=<?= $animal['id'] ?>" 
                                       style="color: #ff4d4d;" 
                                       onclick="return confirm('Supprimer cet animal ?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; background: rgba(255,0,0,0.2); padding: 15px; border-radius: 5px;">
                        🚫 Aucun animal trouvé pour "<?= htmlspecialchars($search) ?>"
                    </p>
                <?php endif; ?>
            <?php else: ?>
                <p style="text-align: center; opacity: 0.8;">Entrez un nom ci-dessus pour lancer la recherche.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>