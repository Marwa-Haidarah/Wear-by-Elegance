<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$isEnfantActive = (isset($_GET['cat']) && in_array($_GET['cat'], ['enfant', 'garcon', 'fille']));
$catActive = $_GET['cat'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"          content="width=device-width, initial-scale=1.0, maximum-scale=5.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="mobile-web-app-capable"      content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="format-detection" content="telephone=no">
    <meta name="theme-color"       content="#6B1A2A">

    <meta name="description" content="Wear by Élégances — Boutique d'artisanat marocain authentique : Jellaba, Kaftan, Bijoux, Belgha et plus encore.">
    <meta name="robots"      content="index, follow">

    <title>Wear by Élégances — Boutique d'Artisanat Marocain</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=Jost:wght@300;400;500;600&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style_header.css">
</head>
<body>

<div class="nav-mobile-overlay" id="navOverlay" onclick="fermerMenu()"></div>

<header class="site-header">

    <button class="hamburger" id="hamburger" onclick="toggleMenu()" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <a href="index.php" class="logo">
        Wear by<em style="font-family:'Cormorant Garamond',serif;font-style:italic;color:var(--or);font-weight:300;">Élégance</em>
    </a>

    <nav class="nav-links" id="navLinks">
       
        <a href="index.php?cat=femme"    class="<?= $catActive === 'femme'   ? 'nav-active' : '' ?>">Femmes</a>
        <a href="index.php?cat=homme"    class="<?= $catActive === 'homme'   ? 'nav-active' : '' ?>">Hommes</a>
        <a href="index.php?cat=Bijoux"   class="<?= $catActive === 'Bijoux'  ? 'nav-active' : '' ?>">Bijoux</a>
        <a href="index.php?cat=Kaftan"   class="<?= $catActive === 'Kaftan'  ? 'nav-active' : '' ?>">Kaftan</a>
        <a href="index.php?cat=Jelaba"   class="<?= $catActive === 'Jelaba'  ? 'nav-active' : '' ?>">Jelaba</a>
        <a href="index.php?cat=cherbil"  class="<?= $catActive === 'cherbil' ? 'nav-active' : '' ?>">Cherbil</a>
        <a href="index.php?cat=blgha"    class="<?= $catActive === 'belgha'  ? 'nav-active' : '' ?>">Belgha</a>
        <a href="index.php?cat=enfant"   class="<?= $isEnfantActive           ? 'nav-active' : '' ?>">Enfants</a>
    </nav>

    <!-- ACTIONS -->
    <div class="header-actions">

        <!-- Recherche -->
        <form action="index.php" method="GET" class="header-search">
            <input type="text" name="query" placeholder="Rechercher…"
                   value="<?= htmlspecialchars($_GET['query'] ?? '') ?>">
            <button type="submit">🔍</button>
        </form>

        <!-- Connexion / Nom utilisateur -->
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="btn-header btn-connexion user-name">
                <?= htmlspecialchars($_SESSION['user_nom']) ?>
            </span>
            <a href="logout.php" class="btn-header btn-deconnexion">Déconnexion</a>
        <?php else: ?>
            <a href="login_controleur.php" class="btn-header btn-connexion">Se connecter</a>
        <?php endif; ?>

        <!--  ADMIN -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="Admin_dashboard_controleur.php" class="btn-header btn-admin">
                ⚙ Admin
            </a>
        <?php endif; ?>

        <!-- Panier -->
        <a href="vue_panier.php" class="btn-header btn-panier" id="cartBtn">
            🛒 Panier
            <span class="cart-badge" id="cartCount">
                <?= isset($_SESSION['panier']) ? array_sum(array_column($_SESSION['panier'], 'quantite')) : 0 ?>
            </span>
        </a>

    </div>
</header>

<div class="promo-bar">
    <span>Livraison dès 100 DH</span>
    <span>Artisans certifiés du Maroc</span>
    <span>Retour sous 30 jours</span>
</div>

<?php if ($isEnfantActive): ?>
<div class="gender-selector">
    <a href="index.php?cat=garcon" class="btn-child <?= $catActive === 'garcon' ? 'active' : '' ?>">👦 Pour Garçons</a>
    <a href="index.php?cat=fille"  class="btn-child <?= $catActive === 'fille'  ? 'active' : '' ?>">👧 Pour Filles</a>
</div>
<?php endif; ?>

<script>
function toggleMenu() {
    var nav     = document.getElementById('navLinks');
    var overlay = document.getElementById('navOverlay');
    var isOpen  = nav.classList.contains('open');
    if (isOpen) {
        fermerMenu();
    } else {
        nav.classList.add('open');
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }
}
function fermerMenu() {
    document.getElementById('navLinks').classList.remove('open');
    document.getElementById('navOverlay').classList.remove('open');
    document.body.style.overflow = '';
}
window.addEventListener('resize', function() {
    if (window.innerWidth > 900) fermerMenu();
});
</script>