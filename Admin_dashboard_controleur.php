<?php
session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$db = connecttobd();
$stmt_ca = $db->query("SELECT SUM(total) FROM commande WHERE statut = 'validee'");
$chiffre_affaires = $stmt_ca->fetchColumn() ?: 0;
// -----------------------------

$produitModel = new Produit($db);
$produitModel = new Produit($db);

if (method_exists($produitModel, 'getProduitsParCategorie')) {
    $liste_produits = $produitModel->getProduitsParCategorie();
} elseif (method_exists($produitModel, 'getProduits')) {
    $liste_produits = $produitModel->getProduits();
} else {
    try {
        $stmt = $db->query('SELECT * FROM produits');
        $liste_produits = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    } catch (PDOException $e) {
        $stmt = $db->query('SELECT * FROM produit');
        $liste_produits = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }
}

include 'Vue_admin_dashboard.php';
?>