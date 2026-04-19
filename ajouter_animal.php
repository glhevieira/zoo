<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_animal = htmlspecialchars($_POST['nom_animal']);
    $id_espece  = intval($_POST['id_espece']);
    $sexe       = $_POST['sexe'];
    $commentaire = htmlspecialchars($_POST['commentaire']);

    $nom_photo = "default_animal.png"; 

    if (isset($_FILES['photo_animal']) && $_FILES['photo_animal']['error'] == 0) {
        $dossier = "images/";
        $nom_photo = time() . "_" . basename($_FILES["photo_animal"]["name"]);
        move_uploaded_file($_FILES["photo_animal"]["tmp_name"], $dossier . $nom_photo);
    }

    try {
        $sql = "INSERT INTO animaux (nom_animal, id_espece, sexe, commentaire, photo) 
                VALUES (:nom, :espece, :sexe, :com, :photo)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nom'    => $nom_animal,
            ':espece' => $id_espece,
            ':sexe'   => $sexe,
            ':com'    => $commentaire,
            ':photo'  => $nom_photo
        ]);

        // Style de confirmation conforme à ton thème
        echo "<body class='login-body' style='display:flex; justify-content:center; align-items:center; height:100vh; font-family:sans-serif;'>";
        echo "<div class='login-glass-container' style='color:white;'>";
        echo "<h2 style='color:#fca311;'>✅ Succès</h2><p>L'animal a été ajouté.</p>";
        echo "</div></body>";

        header("Refresh: 2; url=dashboard.php");
        exit();

    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}