<?php
session_start(); 


if (!isset($_SESSION['user_id'])) {
    header('Location: login_controleur.php?error=auth_required');
    exit();
}

if (isset($_GET['id'])) {
    $id_produit = $_GET['id'];
    
    $action = $_GET['action'] ?? 'ajouter'; 

    if ($action === 'supprimer') {
        if (isset($_SESSION['panier'][$id_produit])) {
            unset($_SESSION['panier'][$id_produit]);
        }
        header('Location: vue_panier.php?msg=supprime');
        exit();
    } 

    else {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }

        if (isset($_SESSION['panier'][$id_produit])) {
            $_SESSION['panier'][$id_produit]++;
        } else {
            $_SESSION['panier'][$id_produit] = 1;
        }

        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header('Location: index.php?statut=ajoute');
        }
        exit();
    }
} else {
    header('Location: index.php');
    exit();
}
?>