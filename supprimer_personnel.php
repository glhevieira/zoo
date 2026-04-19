<?php
session_start();
require_once 'config.php';

// 1. SÉCURITÉ : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    exit("Accès refusé : Vous devez être connecté.");
}

// 2. VÉRIFICATION : Est-ce qu'un ID a été envoyé dans l'URL ?
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    $id_a_supprimer = intval($_GET['id']); // Sécurité : on force l'ID en nombre entier

    try {
        // 3. REQUÊTE DE SUPPRESSION
        // On prépare la requête pour éviter les injections SQL
        $stmt = $pdo->prepare("DELETE FROM personnel WHERE id = :id");
        $stmt->execute([':id' => $id_a_supprimer]);

        // Optionnel : Message de succès (très rapide car redirection immédiate)
        // On redirige vers le dashboard pour voir la liste mise à jour
        header("Location: dashboard.php?msg=suppression_ok");
        exit();

    } catch (PDOException $e) {
        // En cas d'erreur (ex: problème de contrainte de clé étrangère)
        die("Erreur lors de la suppression : " . $e->getMessage());
    }

} else {
    // Si l'ID est manquant, on renvoie simplement au dashboard
    header("Location: dashboard.php");
    exit();
}
?>
