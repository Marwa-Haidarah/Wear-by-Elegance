<!-- vue_accueil.php -->

<!-- ══ HERO ══════════════════════════════════════════════════════ -->
<div class="hero">
    <div class="hero-text">
        <div class="hero-badge">✦ Nouvelle Collection 2026</div>
        <h1>Wear by Élégance — Découvrez la tradition marocaine</h1>
        <p>Du souk de Fès à votre porte — chaque pièce est un héritage vivant, tissé par des mains d'artisans certifiés.</p>
        <a href="#products" class="hero-cta">Découvrir la Collection</a>
    </div>
    <div class="hero-deco">بسم الله</div>
</div>
<!-- ══ ZELLIGE DIVIDER ══════════════════════════════════════════ -->
<div class="zellige-divider"></div>

<!-- ══ BANNIÈRE CADEAU ══════════════════════════════════════════ -->
<div class="gift-banner">
    <div style="display:flex;align-items:center;flex:1;min-width:0;">
        <span class="gift-banner-icon">🎁</span>
        <div class="gift-banner-text">
            <h3>Cadeau Surprise Garanti</h3>
            <p>Chaque achat vous offre un cadeau artisanal exclusif — coffret de savons Beldi, sachet de Ras El Hanout, ou porte-clé en cuir tanné de Fès.</p>
        </div>
    </div>
    <button class="gift-cta-small" onclick="document.getElementById('giftOverlay').style.display='flex'">
        Voir les cadeaux ✦
    </button>
</div>

<!-- ══ POPUP CADEAU ══════════════════════════════════════════════ -->
<div id="giftOverlay" style="display:none;position:fixed;inset:0;background:rgba(74,16,25,0.55);backdrop-filter:blur(2px);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:var(--blanc);max-width:460px;width:90%;border-top:4px solid var(--or);padding:40px;text-align:center;position:relative;border-radius:2px;box-shadow:0 24px 60px rgba(107,26,42,.2);animation:popInUp .35s ease;">
        <button onclick="document.getElementById('giftOverlay').style.display='none'"
                style="position:absolute;top:14px;right:18px;background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--muted);transition:color .2s;"
                onmouseover="this.style.color='var(--bord)'" onmouseout="this.style.color='var(--muted)'">✕</button>

        <div style="font-size:2.8rem;margin-bottom:14px;">🎁</div>
        <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;font-weight:600;color:var(--bord);margin-bottom:6px;">Vos cadeaux possibles</h2>
        <p style="font-size:0.8rem;color:var(--muted);margin-bottom:22px;font-weight:300;">Un cadeau glissé dans votre colis à chaque commande</p>

        <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:24px;text-align:left;">

            <div style="display:flex;align-items:center;gap:14px;padding:14px;background:var(--creme);border:1px solid var(--line);border-left:3px solid var(--or);border-radius:2px;">
                <span style="font-size:1.8rem;flex-shrink:0;">🧼</span>
                <div>
                    <strong style="font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--bord);font-weight:600;">Savons Beldi de Meknès</strong>
                    <p style="font-size:0.78rem;color:var(--muted);margin-top:2px;font-weight:300;">Coffret de 3 savons à l'huile d'argan et au ghassoul</p>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:14px;padding:14px;background:var(--creme);border:1px solid var(--line);border-left:3px solid var(--or);border-radius:2px;">
                <span style="font-size:1.8rem;flex-shrink:0;">🌿</span>
                <div>
                    <strong style="font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--bord);font-weight:600;">Sachet Ras El Hanout</strong>
                    <p style="font-size:0.78rem;color:var(--muted);margin-top:2px;font-weight:300;">Mélange de 27 épices sélectionnées par nos maîtres épiciers</p>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:14px;padding:14px;background:var(--creme);border:1px solid var(--line);border-left:3px solid var(--or);border-radius:2px;">
                <span style="font-size:1.8rem;flex-shrink:0;">🔑</span>
                <div>
                    <strong style="font-family:'Cormorant Garamond',serif;font-size:1rem;color:var(--bord);font-weight:600;">Porte-clé Cuir de Fès</strong>
                    <p style="font-size:0.78rem;color:var(--muted);margin-top:2px;font-weight:300;">Cuir tanné selon la tradition millénaire des tanneurs de Fès</p>
                </div>
            </div>

        </div>

        <p style="font-size:0.75rem;color:var(--muted);margin-bottom:20px;font-weight:300;">
            ✦ Le cadeau est glissé dans votre colis — <strong style="color:var(--bord);">1 achat = 1 cadeau surprise</strong>
        </p>
        <button onclick="document.getElementById('giftOverlay').style.display='none'"
                style="background:var(--bord);color:var(--or-pale);border:none;padding:12px 32px;font-size:0.65rem;letter-spacing:2.5px;text-transform:uppercase;cursor:pointer;font-family:'Jost',sans-serif;font-weight:500;border-radius:2px;transition:background .2s;"
                onmouseover="this.style.background='var(--bord-d)'" onmouseout="this.style.background='var(--bord)'">
            Continuer mes achats ✦
        </button>
    </div>
</div>

<!-- ══ GRILLE PRODUITS ══════════════════════════════════════════ -->
<section class="products-section" id="products">

    <div class="products-header">
        <div>
            <h2 class="section-title">Notre Collection</h2>
            <p class="products-count" id="prodCount"></p>
        </div>
    </div>

    <div class="products-grid">
        <?php if (isset($liste_produits) && $liste_produits):
            $count = 0;
            while ($p = $liste_produits->fetch(PDO::FETCH_ASSOC)):
                $count++;
        ?>
        <div class="prod-card">
            <div class="prod-img-wrap">
                <img src="images/<?= htmlspecialchars($p['image']) ?>"
                     alt="<?= htmlspecialchars($p['nom']) ?>"
                     onerror="this.src='https://via.placeholder.com/400x533/FAF6EE/6B1A2A?text=Artisanat'">
                <div class="card-overlay">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="panier_controleur.php?id=<?= $p['id'] ?>" class="btn-ajouter">
                            🛒 Ajouter au panier
                        </a>
                    <?php else: ?>
                        <a href="login_controleur.php" class="btn-ajouter">
                            🔒 Se connecter
                        </a>
                    <?php endif; ?>
                    <a href="index.php?id=<?= $p['id'] ?>" class="btn-favori">
                        Voir le produit →
                    </a>
                </div>
            </div>
            <div class="prod-info">
                <?php if (!empty($p['cadeau'])): ?>
                    <div style="font-size:0.58rem;color:var(--or-d);letter-spacing:1.5px;text-transform:uppercase;font-weight:600;margin-bottom:5px;font-family:'Jost',sans-serif;">
                        🎁 <?= htmlspecialchars($p['cadeau']) ?>
                    </div>
                <?php endif; ?>
                <div class="prod-categorie"><?= htmlspecialchars($p['type_produit'] ?? '') ?></div>
                <h3 class="prod-nom">
                    <a href="index.php?id=<?= $p['id'] ?>" style="text-decoration:none;color:inherit;">
                        <?= htmlspecialchars($p['nom']) ?>
                    </a>
                </h3>
                <div class="prod-prix-wrap">
                    <span class="prod-prix"><?= number_format($p['prix'], 2, ',', ' ') ?> DH</span>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if ($count === 0): ?>
            <p style="color:var(--muted);font-style:italic;padding:40px 0;grid-column:1/-1;text-align:center;font-size:0.9rem;font-weight:300;">
                Aucun produit trouvé.
            </p>
        <?php else: ?>
            <script>
                document.getElementById('prodCount').textContent = '<?= $count ?> articles disponibles';
            </script>
        <?php endif; ?>

        <?php endif; ?>
    </div>

</section>

<style>
@keyframes popInUp {
    from { transform: translateY(20px) scale(.96); opacity: 0; }
    to   { transform: translateY(0) scale(1);      opacity: 1; }
}
</style>

<script>
// Fermer popup en cliquant dehors
document.getElementById('giftOverlay').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});

document.addEventListener('DOMContentLoaded', function () {
    // Scroll auto vers produits si filtre actif
    var hasFilter = <?= (isset($_GET['cat']) || isset($_GET['query'])) ? 'true' : 'false' ?>;
    if (hasFilter) {
        var target = document.getElementById('products');
        if (target) setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 150);
    }
    // Scroll depuis nav
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var href = this.getAttribute('href');
            if (href && href.indexOf('index.php') !== -1) {
                e.preventDefault();
                sessionStorage.setItem('scrollToProducts', '1');
                window.location.href = href;
            }
        });
    });
    if (sessionStorage.getItem('scrollToProducts') === '1') {
        sessionStorage.removeItem('scrollToProducts');
        var target = document.getElementById('products');
        if (target) setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 150);
    }
});
</script>