<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue au Zoo de la Palmyre</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Styles spécifiques pour l'accueil pour compléter ton style.css */
        .hero-section {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('lion_acc.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 20px;
        }
        .hero-content h1 { font-size: 4em; margin-bottom: 10px; color: #fca311; }
        .hero-content p { font-size: 1.5em; max-width: 800px; margin-bottom: 30px; }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin-top: 40px;
        }
        .info-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        .btn-access {
            display: inline-block;
            background: #fca311;
            color: #1a1a1a;
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2em;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-access:hover { background: #4a6741; color: white; transform: scale(1.05); }
    </style>
</head>
<body>

    <section class="hero-section">
        <div class="hero-content">
            <h1>Zoo de la Palmyre</h1>
            <p>Découvrez l'un des parcs zoologiques les plus renommés d'Europe, niché au cœur d'une forêt de pins de 18 hectares.</p>
            
            <div class="info-grid">
                <div class="info-card">
                    <i class="fas fa-map-marker-alt" style="color: #fca311; font-size: 2em; margin-bottom: 10px;"></i>
                    <h3>Emplacement</h3>
                    <p>Les Mathes, Charente-Maritime (17), France.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-paw" style="color: #fca311; font-size: 2em; margin-bottom: 10px;"></i>
                    <h3>Biodiversité</h3>
                    <p>Plus de 1600 animaux et 115 espèces différentes à découvrir.</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-clock" style="color: #fca311; font-size: 2em; margin-bottom: 10px;"></i>
                    <h3>Horaires</h3>
                    <p>Ouvert tous les jours de l'année, de 9h à 19h.</p>
                </div>
            </div>

            <a href="login.php" class="btn-access">
                <i class="fas fa-user-lock"></i> Espace Personnel
            </a>
        </div>
    </section>

</body>
</html>