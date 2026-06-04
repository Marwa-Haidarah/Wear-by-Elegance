<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - Artisana Morocco</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page-body">

    <div class="login-wrapper">

        <div class="forgot-header">
            <span class="forgot-icon">🔑</span>
            <h2>MOT DE PASSE OUBLIÉ</h2>
            <p class="forgot-subtitle">Entrez votre email pour recevoir un code de réinitialisation.</p>
        </div>

        <?php if (!empty($erreur)): ?>
            <div class="error-message"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <?php if (!empty($message)): ?>
            <div class="success-message"><?= $message ?></div>
            <form action="recuperation_mdp.php" method="POST">
                <div class="form-group">
                    <label>ENTREZ LE CODE :</label>
                    <input type="text" name="code" placeholder="123456" maxlength="6"
                           style="letter-spacing:6px;font-size:1.2rem;text-align:center;" required>
                </div>
                <button type="submit" name="verifier" class="btn-login-submit">
                    VÉRIFIER LE CODE
                </button>
            </form>

        <?php else: ?>
            <form action="recuperation_mdp.php" method="POST">
                <div class="form-group">
                    <label>VOTRE EMAIL :</label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                </div>
                <button type="submit" name="envoyer" class="btn-login-submit">
                    OBTENIR LE CODE
                </button>
            </form>
        <?php endif; ?>

        <p class="login-footer-link">
            <a href="login_controleur.php">← Retour à la connexion</a>
        </p>

    </div>

    <?php include('pied_de_page.html'); ?>

</body>
</html>