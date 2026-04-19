<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération et nettoyage rapide des entrées
    $login = htmlspecialchars(trim($_POST['login']));
    $mdp   = $_POST['password'];

    try {
        // 2. Recherche de l'utilisateur par son login uniquement
        $stmt = $pdo->prepare("SELECT * FROM personnel WHERE login = :login");
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        // 3. Vérification sécurisée du mot de passe
        // password_verify compare le mot de passe saisi avec le hash stocké en BDD
        if ($user && password_verify($mdp, $user['password'])) {
            
            // 4. Régénération de l'ID de session (Sécurité contre la fixation de session)
            session_regenerate_id();

            // 5. Stockage des informations utiles
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['nom']      = $user['nom'];
            $_SESSION['prenom']   = $user['prenom'];
            $_SESSION['fonction'] = $user['fonction'];// 'Directeur' ou 'Employé'
            $_SESSION['photo']    = $user['photo']; 

            // 6. Redirection vers le tableau de bord
            header("Location: dashboard.php");
            exit();

        } else {
            // Message générique pour ne pas aider un éventuel pirate
            $erreur = "Identifiant ou mot de passe incorrect.";
            header("Location: login.php?error=" . urlencode($erreur));
            exit();
        }

    } catch (PDOException $e) {
        die("Erreur technique : " . $e->getMessage());
    }
} else {
    // Si on accède au fichier sans POST, retour au formulaire
    header("Location: login.php");
    exit();
}