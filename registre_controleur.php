<?php
require_once 'connexionDB.php';

if (isset($_POST['inscrire'])) { 
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $pass = $_POST['password'];

    if (empty($nom) || empty($email) || empty($pass)) {
        $erreur = "Tous les champs sont obligatoires.";
    } 
    elseif (!preg_match("/^[a-zA-Z\s]*$/", $nom)) {
        $erreur = "Le nom ne doit contenir que des lettres.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Le format de l'email est invalide.";
    }
    else {
        try {
            $pdo = connecttobd();
            
        
            $sql = "INSERT INTO users (nom, email, password, role) 
                    VALUES (:nom, :email, :pass, 'client')";
            
            $stmt = $pdo->prepare($sql);
            $success = $stmt->execute([
                ':nom'   => $nom,
                ':email' => $email,
                ':pass'  => $pass
            ]);
            
            if ($success) {
                $message = "Inscription réussie !";
                include 'vue_login.php'; 
                exit();
            }
        } catch (PDOException $e) {
            die("Erreur : " . $e->getMessage()); 
        }
    }
}
include 'vue_registre.php';
?>