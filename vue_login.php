<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Identification - Artisana Morocco</title>
    <link rel="stylesheet" href="style_login.css">
</head>
<body class="login-page-body">

<div class="page">

  <div class="left">
    <div class="brand">
      <div class="brand-name">Wear by Élégance</em></div>
      <span class="brand-arabic">صناعة يدوية أصيلة</span>
      <span class="brand-sub">— L'Artisanat du Maroc —</span>
    </div>
    <div class="hero-copy">
      <h2>L'Artisanat<br><em>Authentique</em><br>du Maroc</h2>
      <p>Chaque pièce porte en elle l'âme d'un artisan et la mémoire d'une civilisation millénaire.</p>
    </div>
    <div class="badges">
      <div class="badge">
        <div class="badge-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round">
            <rect x="1" y="3" width="15" height="13" rx="1"/>
            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
            <circle cx="5.5" cy="18.5" r="2.5"/>
            <circle cx="18.5" cy="18.5" r="2.5"/>
          </svg>
        </div>
        <div class="badge-text">
          <strong>Livraison Maroc</strong>
          <span>Partout au Maroc · dès 30 DH</span>
        </div>
      </div>
      <div class="badge">
        <div class="badge-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round">
            <polyline points="23 4 23 10 17 10"/>
            <path d="M20.49 15a9 9 0 11-2.12-9.36L23 10"/>
          </svg>
        </div>
        <div class="badge-text">
          <strong>Remboursement</strong>
          <span>Garanti sous 30 jours</span>
        </div>
      </div>
      <div class="badge">
        <div class="badge-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round">
            <rect x="1" y="4" width="22" height="16" rx="2"/>
            <line x1="1" y1="10" x2="23" y2="10"/>
          </svg>
        </div>
        <div class="badge-text">
          <strong>Paiement Sécurisé</strong>
          <span>En espèces à la livraison</span>
        </div>
      </div>
    </div>
  </div>

  <div class="right">
    <div class="form-card">
      <div class="form-header">
             <h1>Bienvenue dans votre univers traditionnel </h1>
      </div>

      <?php if(isset($erreur)): ?>
        <div class="error-message"><?php echo $erreur; ?></div>
      <?php endif; ?>

      <form action="login_controleur.php" method="POST">
        <div class="field">
          <label>Nom utilisateur (email)</label>
          <input type="email" name="login" placeholder="votre@email.com" required>
        </div>
        <div class="field">
          <label>Mot de passe</label>
          <input type="password" name="password" required>
          <a href="recuperation_mdp.php" class="forgot-link">Mot de passe oublié ?</a>
        </div>
        <button type="submit" name="valider" class="btn-submit">SE CONNECTER</button>
      </form>

      <p class="login-footer-link">Pas encore de compte ? <a href="registre_controleur.php">Inscrivez-vous ici</a></p>

    </div>
  </div>

</div>

</body>
</html>