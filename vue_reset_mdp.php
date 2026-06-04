<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe - Artisana Morocco</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page-body">

    <div class="login-wrapper">

        <div class="forgot-header">
            <span class="forgot-icon">🔒</span>
            <h2>NOUVEAU MOT DE PASSE</h2>
            <p class="forgot-subtitle">Choisissez un nouveau mot de passe sécurisé.</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="success-message"><?= htmlspecialchars($message) ?></div>
            <p class="login-footer-link">
                <a href="login_controleur.php">← Se connecter</a>
            </p>

        <?php else: ?>

            <?php if (!empty($erreur)): ?>
                <div class="error-message"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <form action="reset_mdp.php" method="POST">
                <div class="form-group">
                    <label>NOUVEAU MOT DE PASSE :</label>
                    <input type="password" name="mdp" placeholder="••••••••" required>
                </div>
                <div class="form-group">
                    <label>CONFIRMER MOT DE PASSE :</label>
                    <input type="password" name="mdp_confirm" placeholder="••••••••" required>
                </div>
                <button type="submit" name="confirmer" class="btn-login-submit">
                    ENREGISTRER
                </button>
            </form>

        <?php endif; ?>

    </div>
</body>
</html>