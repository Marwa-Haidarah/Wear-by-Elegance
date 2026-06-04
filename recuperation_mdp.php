<?php
session_start();
require_once 'connexionDB.php';

$message = '';
$erreur  = '';

if (isset($_POST['envoyer'])) {
    $email = trim($_POST['email']);

    try {
        $pdo  = connecttobd();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $code    = rand(100000, 999999);
            $expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

            $stmtUp = $pdo->prepare("UPDATE users SET reset_token = :code, reset_expires = :expires WHERE email = :email");
            $stmtUp->execute([':code' => $code, ':expires' => $expires, ':email' => $email]);

            $_SESSION['reset_email'] = $email;

            $message = "Votre code de récupération est : <b style='font-size:1.5rem;letter-spacing:4px;color:#CC0000;'>$code</b>";

        } else {
            $erreur = "Aucun compte trouvé avec cet email.";
        }
    } catch (PDOException $e) {
        $erreur = "Erreur de connexion : " . $e->getMessage();
    }
}

if (isset($_POST['verifier'])) {
    $code_saisi = trim($_POST['code']);
    $email      = $_SESSION['reset_email'] ?? '';

    if (empty($email)) {
        $erreur = "Session expirée, veuillez recommencer.";
    } else {
        try {
            $pdo  = connecttobd();
           $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND reset_token = :code AND reset_expires > NOW()");
            $stmt->execute([':email' => $email, ':code' => $code_saisi]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $stmtClear = $pdo->prepare("UPDATE users SET reset_token = NULL WHERE email = :email");
                $stmtClear->execute([':email' => $email]);

                $_SESSION['reset_ok'] = true;
                header('Location: reset_mdp.php');
                exit();
            } else {
                $erreur = "Code incorrect ou expiré.";
            }
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la vérification : " . $e->getMessage();
        }
    }
}

include 'vue_recuperation_mdp.php';
?>