<?php
session_start();
require_once 'config.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération et sécurisation des données
    $nom        = htmlspecialchars($_POST['nom']);
    $prenom     = htmlspecialchars($_POST['prenom']);
    $date_naiss = $_POST['date_naiss']; 
    $login      = htmlspecialchars($_POST['login']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // Mission 11
    $salaire    = floatval($_POST['salaire']);
    $sexe       = $_POST['sexe'];
    $fonction   = $_POST['fonction'];

    // 2. Gestion de l'upload de la photo
    $nom_photo = 'default_user.png'; // Valeur par défaut
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $repertoire = "images/";
        // On crée un nom unique pour éviter d'écraser des fichiers existants
        $nom_photo = time() . "_" . basename($_FILES["photo"]["name"]);
        move_uploaded_file($_FILES["photo"]["tmp_name"], $repertoire . $nom_photo);
    }

    try {
        // 3. Requête SQL 
        $sql = "INSERT INTO personnel (nom, prenom, date_de_naissance, login, password, salaire, sexe, fonction, photo) 
                VALUES (:nom, :prenom, :date_n, :login, :pass, :salaire, :sexe, :fonction, :photo)";
        
        $stmt = $pdo->prepare($sql);
        
        // Exécution avec TOUS les paramètres 
        $stmt->execute([
            ':nom'      => $nom,
            ':prenom'   => $prenom,
            ':date_n'   => $date_naiss,
            ':login'    => $login,
            ':pass'     => $password,
            ':salaire'  => $salaire,
            ':sexe'     => $sexe,
            ':fonction' => $fonction,
            ':photo'    => $nom_photo
        ]);

        $message = "<p style='color:green;'>Inscription réussie ! <a href='login.php'>Connectez-vous ici</a></p>";
    } catch (PDOException $e) {
        $message = "<p style='color:red;'>Erreur : " . $e->getMessage() . "</p>";
    }
    // Redirection automatique vers login.php après 2 secondes
header("Refresh: 2; url=login.php"); 
exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Zoo - Inscription Personnel</title>
    <link rel="stylesheet" href="style.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="login-body">

    <div class="login-glass-container" style="width: 450px;">
        <h1>Inscription</h1>
        <?= $message ?>
        
        <form id="formInscription" action="inscription.php" method="POST" enctype="multipart/form-data">
            
            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="nom" class="login-input" placeholder="Nom" required>
            </div>

            <div class="input-group">
                <i class="fas fa-user input-icon"></i>
                <input type="text" name="prenom" class="login-input" placeholder="Prénom" required>
            </div>

            <div class="input-group">
                <i class="fas fa-calendar input-icon"></i>
                <input type="date" name="date_naiss" class="login-input" required title="Date de naissance">
            </div>

            <div class="input-group">
                <i class="fas fa-at input-icon"></i>
                <input type="text" name="login" class="login-input" placeholder="Identifiant (Login)" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" id="password" name="password" class="login-input" placeholder="Mot de passe" required>
                <small id="passwordHelp" style="color: #ddd; display:block; margin-top:5px;"></small>
            </div>

            <div class="input-group">
                <i class="fas fa-coins input-icon"></i>
                <input type="number" step="0.01" name="salaire" class="login-input" placeholder="Salaire mensuel" required>
            </div>

            <div class="input-group">
                <i class="fas fa-venus-mars input-icon"></i>
                <select name="sexe" class="login-input" style="padding-left: 50px;">
                    <option value="H">Homme</option>
                    <option value="F">Femme</option>
                </select>
            </div>

            <div class="input-group">
                <i class="fas fa-briefcase input-icon"></i>
                <select name="fonction" class="login-input" style="padding-left: 50px;">
                    <option value="Employé">Employé</option>
                    <option value="Directeur">Directeur</option>
                </select>
            </div>

            <div class="input-group">
                <label style="color: white; display: block; margin-bottom: 5px;">Photo de profil :</label>
                <input type="file" name="photo" class="login-input" accept="image/*">
            </div>

            <button type="submit" class="btn-login">Créer le compte</button>
        </form>

        <p class="signup-text">
            Déjà un compte ? <a href="login.php" class="signup-link">Se connecter</a>
        </p>
    </div>

    <script>
    document.getElementById('formInscription').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const helpText = document.getElementById('passwordHelp');

        // Vérification de la longueur du mot de passe
        if (password.length < 6) {
            e.preventDefault(); // Empêche l'envoi du formulaire
            alert("Sécurité : Le mot de passe doit contenir au moins 6 caractères.");
            helpText.innerText = "❌ Trop court (min 6 caractères)";
            helpText.style.color = "#ff4d4d";
        }
    });

    // Optionnel : vérification en temps réel
    document.getElementById('password').addEventListener('input', function() {
        if (this.value.length >= 6) {
            document.getElementById('passwordHelp').innerText = "✅ Longueur valide";
            document.getElementById('passwordHelp').style.color = "#4dff4d";
        }
    });
    </script>

</body>
</html>