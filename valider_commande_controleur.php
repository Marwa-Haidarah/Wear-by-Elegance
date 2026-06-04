<?php
session_start();
require_once 'connexionDB.php';
require_once 'commande.php'; 

if (!isset($_SESSION['user_id']) || empty($_SESSION['panier'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = connecttobd();
    $commandeModel = new Commande($db);

    $adresse = htmlspecialchars($_POST['adresse']);
    $tel = htmlspecialchars($_POST['telephone']);

    $total = 0;
    foreach ($_SESSION['panier'] as $id => $qte) {
        $stmt = $db->prepare("SELECT prix FROM produits WHERE id = ?");
        $stmt->execute([$id]);
        $produit = $stmt->fetch();
        if ($produit) {
            $total += $produit['prix'] * $qte;
        }
    }

    $resultat = $commandeModel->enregistrer($_SESSION['user_id'], $total, $_SESSION['panier'], $adresse, $tel);

    if ($resultat) {
        unset($_SESSION['panier']);
        header('Location: vue_confirmation.php');
        exit();
    } else {
        header('Location: vue_panier.php?error=sql');
        exit();
    }
}
?>