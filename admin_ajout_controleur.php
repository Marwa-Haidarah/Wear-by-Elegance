<?php

session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if (isset($_POST['valider_ajout'])) {

    $nom   = htmlspecialchars(trim($_POST['nom']));
    $prix  = floatval($_POST['prix']);
    $genre = $_POST['genre'] ?? 'homme';

        $type = trim($_POST['type_produit'] ?? '');

    $normalisation = [
        'jellaba'  => 'jelaba',
        'jilaba'   => 'jelaba',
        'jabadour' => 'jabador',
        'djabador' => 'jabador',
        'blgha'    => 'belgha',
        'balgha'   => 'belgha',
        'caftan'   => 'kaftan',
    ];
    if (isset($normalisation[strtolower($type)])) {
        $type = $normalisation[strtolower($type)];
    }

    $cadeau_custom = trim($_POST['cadeau_custom'] ?? '');
    $cadeau_select = trim($_POST['cadeau'] ?? '');
    $cadeau = ($cadeau_custom !== '') ? $cadeau_custom : $cadeau_select;

    $image_name  = $_FILES['image']['name']  ?? '';
    $image_tmp   = $_FILES['image']['tmp_name'] ?? '';
    $image_error = $_FILES['image']['error'] ?? 1;

    if ($image_error === 0 && $image_tmp !== '') {

        $ext        = pathinfo($image_name, PATHINFO_EXTENSION);
        $image_safe = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $image_name);
        $destination = "images/" . $image_safe;

        if (!is_dir('images')) mkdir('images', 0755, true);

        if (move_uploaded_file($image_tmp, $destination)) {

            $db = connecttobd();
            $produitModel = new Produit($db);

            if ($produitModel->ajouterProduit($nom, $prix, $type, $genre, $image_safe, $cadeau)) {
                header('Location: Admin_dashboard_controleur.php?success=produit_ajoute');
                exit();
            } else {
                $erreur = "Erreur lors de l'enregistrement en base de données.";
            }

        } else {
            $erreur = "Échec du déplacement de l'image.";
        }

    } else {
        $erreur = "Erreur upload image (code: {$image_error}).";
    }
}

include 'vue_admin_ajout.php';
?>