<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoo - Connexion</title>
    <link rel="stylesheet" href="style.css?v=1.1">
    <link rel="stylesheet" href="">
</head>
<body class="login-body">

    <div class="login-glass-container">
        <h1>Zoo</h1>
        
        <form action="login_post.php" method="POST">
            
            <div class="input-group">
                <i class="fas fa-user input-icon"></i> <input type="text" name="login" class="login-input" placeholder="Login" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock input-icon"></i> <input type="password" name="password" class="login-input" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <p class="signup-text">
            Pas encore inscrit ?<br>
            <a href="inscription.php" class="signup-link">Inscrivez-vous.</a>
        </p>
    </div>

</body>
</html>