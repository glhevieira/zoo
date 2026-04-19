<link rel="stylesheet" href="style.css?v=<?= time(); ?>">

<body class="form-animal-body">

    <div class="form-glass-container">
        <h1><i class="fas fa-plus-circle"></i> Ajouter un Animal</h1>

        <form action="traitement_animal.php" method="POST" enctype="multipart/form-data">
            
            <label for="nom_animal">Nom de l'animal :</label>
            <input type="text" name="nom_animal" id="nom_animal" placeholder="Ex: Simba" required>

            <label for="id_espece">Espèce :</label>
            <select name="id_espece" id="id_espece">
                <?php foreach ($toutes_les_especes as $espece): ?>
                    <option value="<?= $espece['id'] ?>"><?= htmlspecialchars($espece['nom_espece']) ?></option>
                <?php endforeach; ?>
            </select>

            <label for="sexe">Sexe :</label>
            <select name="sexe" id="sexe">
                <option value="M">Mâle</option>
                <option value="F">Femelle</option>
            </select>

            <label for="commentaire">Observations :</label>
            <textarea name="commentaire" id="commentaire" rows="3" placeholder="Régime, santé..."></textarea>

            <label for="photo_animal">Photo de l'animal :</label>
            <input type="file" name="photo_animal" id="photo_animal" accept="image/*">

            <button type="submit" class="btn-submit-zoo">Enregistrer dans le Zoo</button>
            
            <a href="dashboard.php" class="back-link-zoo">
                <i class="fas fa-times"></i> Annuler et quitter
            </a>
        </form>
    </div>

</body>