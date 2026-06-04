<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'connexionDB.php';
require_once 'produit.php';
require_once 'tracker.php';

$db = connecttobd();
$produitModel = new Produit($db);

// Enregistrer la visite
enregistrerVisite($db, $_SERVER['REQUEST_URI']);

// reviews 
require_once 'review_controleur.php';

// Ajouter review
if (isset($_POST['action']) && $_POST['action'] === 'add_review' && isset($_SESSION['user_id'])) {
    ajouterReview(
        $db,
        (int)$_GET['id'],
        $_SESSION['user_id'],
        (int)$_POST['note'],
        $_POST['commentaire']
    );
    header('Location: index.php?id=' . (int)$_GET['id']);
    exit();
}

// Supprimer review
if (isset($_GET['delete_review']) && isset($_SESSION['user_id'])) {
    supprimerReview($db, (int)$_GET['delete_review'], $_SESSION['user_id']);
    header('Location: index.php?id=' . (int)$_GET['id']);
    exit();
}

//PAGE PRODUIT
if (isset($_GET['id'])) {
    $produit = $produitModel->getProduitById((int)$_GET['id']);

    if (!$produit) {
        header('Location: index.php');
        exit();
    }

    $similaires = $produitModel->getProduitsParCategorieOrGenre($produit['type_produit']);

    include 'header.php';
    include 'vue_produit.php';
    exit();
}

$query     = isset($_GET['query']) ? htmlspecialchars($_GET['query']) : null;
$categorie = isset($_GET['cat'])   ? htmlspecialchars($_GET['cat'])   : null;

if ($query) {
    $liste_produits = $produitModel->rechercherProduits($query);
} elseif ($categorie) {
    $liste_produits = $produitModel->getProduitsParCategorieOrGenre($categorie);
} else {
    $liste_produits = $produitModel->getProduitsParCategorieOrGenre(null);
}

include 'header.php';
include 'vue_accueil.php';
?>