<?php
session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

$db = connecttobd();
$produitModel = new Produit($db);

if (isset($_GET['id']) && !isset($_POST['valider_modif'])) {
    $id = $_GET['id'];
    $produit = $produitModel->getProduitById($id);
    
    if (!$produit) {
        header('Location: Admin_dashboard_controleur.php');
        exit();
    }
    include 'vue_admin_modifier.php';
} 

else if (isset($_POST['valider_modif'])) {
    $id = $_POST['id'];
    $nom = htmlspecialchars($_POST['nom']); 
    $prix = $_POST['prix'];
    $type = $_POST['type_produit'];
    $genre = $_POST['genre'] ?? '';

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image_name);
    } else {
        $image_name = $_POST['ancienne_image']; 
    }

    if ($produitModel->modifierProduit($id, $nom, $prix, $type, $genre, $image_name)) {
        header('Location: Admin_dashboard_controleur.php?msg=updated');
        exit();
    } else {
        echo "Erreur lors de la modification du produit.";
    }
}
?>