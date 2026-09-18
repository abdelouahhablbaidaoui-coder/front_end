<?php

session_start();
if (!isset($_SESSION['admin_nom'])) {
    header("Location: Authentification.php");
    exit;
}

require_once 'connexion.php';

if (isset($_GET['ref'])) {
    $ref_produit = $_GET['ref'];

    try {
        $sql = "DELETE FROM produit WHERE reference = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$ref_produit]);
        
        header("Location: Tablebord.php");
        exit;

    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
} else {
    
    header("Location: Tablebord.php");
    exit;
}
?>