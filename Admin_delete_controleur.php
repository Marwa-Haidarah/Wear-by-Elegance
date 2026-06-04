<?php
session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && isset($_GET['id'])) {
    
    $db = connecttobd();
    $produitModel = new Produit($db);
    
    if ($produitModel->supprimerProduit($_GET['id'])) {
        $status = "deleted";
    } else {
        $status = "error";
    }
}

header('Location: Admin_dashboard_controleur.php'); 
exit(); 
?>