<?php
session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

$db = connecttobd();
$produitModel = new Produit($db);

$query = isset($_GET['query']) ? $_GET['query'] : '';

$articles = $produitModel->rechercherProduits($query);

$titre_recherche = "Résultats pour : " . htmlspecialchars($query);

include 'index.php'; 
?>