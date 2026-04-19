<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['fonction']) || $_SESSION['fonction'] !== 'Directeur') {
    die("Accès réservé à la direction.");
}

$stmt = $pdo->query("SELECT id, nom, prenom, fonction, login, photo FROM personnel ORDER BY nom ASC");
$employes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>💼 Liste du Personnel</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="liste-body">

    <div class="main-container">
        <div style="margin-bottom: 20px;">
            <a href="dashboard.php" style="color: #fca311; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Retour au Dashboard
            </a>
        </div>

        <h1><i class="fas fa-paw"></i> Personnel du Zoo</h1>

        <table>
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Nom & Prénom</th>
                    <th>Poste</th>
                    <th>Identifiant</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employes as $e): ?>
                <tr>
                    <td>
                        <img src="images/<?= !empty($e['photo']) ? $e['photo'] : 'default_user.png' ?>" 
                             style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
                    </td>
                    <td><?= htmlspecialchars($e['nom']) ?> <?= htmlspecialchars($e['prenom']) ?></td>
                    <td><?= htmlspecialchars($e['fonction']) ?></td>
                    <td><code><?= htmlspecialchars($e['login']) ?></code></td>
                    <td style="text-align: center;">
                        <a href="modifier.php?id=<?= $e['id'] ?>" style="color: #00d1b2; margin-right: 15px;"><i class="fas fa-edit"></i></a>
                        <a href="supprimer.php?id=<?= $e['id'] ?>" style="color: #ff3860;"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>