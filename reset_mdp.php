<?php
session_start();
require_once 'connexionDB.php';

if (!isset($_SESSION['reset_ok']) || $_SESSION['reset_ok'] !== true) {
    header('Location: recuperation_mdp.php');
    exit();
}

$message = '';
$erreur  = '';

if (isset($_POST['confirmer'])) {
    $mdp         = $_POST['mdp'];
    $mdp_confirm = $_POST['mdp_confirm'];
    $email       = $_SESSION['reset_email'] ?? '';

    if (empty($email)) {
        $erreur = "Session expirée, veuillez recommencer.";
    } elseif ($mdp !== $mdp_confirm) {
        $erreur = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($mdp) < 6) {
        $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        try {
            $pdo  = connecttobd();
          $stmt = $pdo->prepare("UPDATE users SET password = :mdp WHERE email = :email");
          $stmt->execute([':mdp' => $mdp, ':email' => $email]);
            unset($_SESSION['reset_ok']);
            unset($_SESSION['reset_email']);

            $_SESSION['success_msg'] = "Mot de passe mis à jour avec succès. Connectez-vous.";
            header('Location: login_controleur.php');
            exit();

        } catch (PDOException $e) {
            $erreur = "Erreur technique : " . $e->getMessage();
        }
    }
}

include 'vue_reset_mdp.php';
?>