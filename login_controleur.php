
<?php
session_start();

require_once 'connexionDB.php';

if (isset($_POST['valider'])) {
    
    $email = $_POST['login'];
    $pass = $_POST['password'];

    try {
        $pdo = connecttobd();

        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $pass == $user['password']) {
            
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['role']     = $user['role'];

            //gift
            // On vérifie dans la table des commandes si l'utilisateur a déjà acheté
            $sqlGift = "SELECT COUNT(*) FROM commande WHERE user_id = :uid";
            $stmtGift = $pdo->prepare($sqlGift);
            $stmtGift->execute([':uid' => $user['id']]);
            $hasPurchased = $stmtGift->fetchColumn();

            // Si le compte est superieur a 0, on active le statut gift
            $_SESSION['has_gift'] = ($hasPurchased > 0) ? true : false;

            //Redirection dynamique selon le rôle
           
                if ($user['role'] === 'admin') {
                    header('Location: index.php');  
                } else {
                    header('Location: index.php');
                }
                            exit();
            
        } else {
            // Message d'erreur
            $erreur = "Identifiants incorrects (Email ou mot de passe invalide).";
        }

    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}


include 'vue_login.php';
?>