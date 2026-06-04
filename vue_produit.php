<?php

if (!isset($produit) || empty($produit)): ?>
    <div style="text-align:center;padding:80px;color:var(--muted);">Produit non trouvé.</div>
<?php else:
    $type = strtolower($produit['type_produit'] ?? '');

    $couleurs_dispo = [
        'jelaba'  => ['#8B1A1A','#1A3D5C','#2D5A27','#4A3728','#1A1A2E','#7D6608','#5C4033','#B5651D'],
        'kaftan'  => ['#722F37','#1A3D5C','#4B0082','#2D5A27','#C5A059','#1A1A2E','#8B4513','#A0522D'],
        'jabador' => ['#2E4057','#1B5E45','#4A1019','#3D2B1F','#1A1A2E','#556B2F','#8B4513','#483D8B'],
        'bijoux'  => ['#C5A059','#C0C0C0','#B87333','#FFD700','#E8C0C0','#A8D8A8','#C5A0C5','#8B4513'],
        'cherbil' => ['#8B4513','#C5A059','#1A1A2E','#722F37','#2D5A27','#4A3728','#D4A017','#5C4033'],
        'belgha'  => ['#C5A059','#8B4513','#1A1A2E','#D4A017','#4A3728','#722F37','#5C4033','#2D5A27'],
    ];

    $tailles_dispo = [
        'jelaba'  => ['XS','S','M','L','XL','XXL'],
        'kaftan'  => ['S','M','L','XL','XXL'],
        'jabador' => ['S','M','L','XL','XXL'],
        'bijoux'  => [], 
        'cherbil' => ['36','37','38','39','40','41','42','43','44','45'],
        'belgha'  => ['36','37','38','39','40','41','42','43','44','45'],
    ];

    $couleurs = $couleurs_dispo[$type] ?? [];
    $tailles  = $tailles_dispo[$type]  ?? ['S','M','L','XL'];

    $is_chaussure = in_array($type, ['cherbil','belgha']);
?>

<link rel="stylesheet" href="style_vue_produit.css">

<div class="produit-page">

]    <div class="breadcrumb">
        <a href="index.php">Accueil</a>
        <span>✦</span>
        <a href="index.php?cat=<?= htmlspecialchars($produit['type_produit']) ?>">
            <?= htmlspecialchars(ucfirst($produit['type_produit'])) ?>
        </a>
        <span>✦</span>
        <span><?= htmlspecialchars($produit['nom']) ?></span>
    </div>

    <div class="produit-detail">

        <div class="produit-image-wrap">
            <img src="images/<?= htmlspecialchars($produit['image']) ?>"
                 alt="<?= htmlspecialchars($produit['nom']) ?>"
                 onerror="this.src='https://via.placeholder.com/600x800/FAF6EE/8B4513?text=Artisanat'">
            <?php if (!empty($produit['cadeau'])): ?>
                <div class="produit-gift-badge">🎁 <?= htmlspecialchars($produit['cadeau']) ?></div>
            <?php endif; ?>
        </div>

        <div class="produit-infos">

            <div class="produit-categorie-tag">
                <?= htmlspecialchars(ucfirst($produit['type_produit'])) ?>
                <?php if (!empty($produit['genre'])): ?>
                    · <?= htmlspecialchars(ucfirst($produit['genre'])) ?>
                <?php endif; ?>
            </div>

            <h1 class="produit-titre"><?= htmlspecialchars($produit['nom']) ?></h1>

            <div class="produit-prix-bloc">
                <span class="produit-prix"><?= number_format($produit['prix'], 2, ',', ' ') ?> DH</span>
            </div>

            <div class="zellige-divider" style="margin:20px 0;opacity:0.4"></div>

            <?php if (!empty($couleurs)): ?>
            <div class="couleurs-section">
                <label>
                    Couleur disponible
                    <span id="couleur-choisie"></span>
                </label>
                <div class="couleurs-list" id="couleurs-list">
                    <?php
                    $noms_couleurs = [
                        '#8B1A1A' => 'Bordeaux',   '#1A3D5C' => 'Marine',
                        '#2D5A27' => 'Vert sauge', '#4A3728' => 'Marron',
                        '#1A1A2E' => 'Noir nuit',  '#7D6608' => 'Olive',
                    ];
                    foreach ($couleurs as $c):
                        $nom = $noms_couleurs[$c] ?? 'Couleur';
                    ?>
                    <div class="couleur-dot"
                         style="background:<?= $c ?>;"
                         data-couleur="<?= $c ?>"
                         data-nom="<?= $nom ?>"
                         title="<?= $nom ?>"
                         onclick="choisirCouleur(this)">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($tailles)): ?>
            <div class="tailles-section">
                <label>
                    <?= $is_chaussure ? 'Pointure' : 'Taille' ?> disponible
                    <span id="taille-choisie"></span>
                </label>
                <div class="tailles-list" id="tailles-list">
                    <?php foreach ($tailles as $t): ?>
                    <button type="button" class="taille-btn"
                            data-taille="<?= $t ?>"
                            onclick="choisirTaille(this)">
                        <?= $t ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($produit['cadeau'])): ?>
            <div class="produit-cadeau-info">
                <span>🎁</span>
                <div>
                    <strong>Cadeau inclus</strong>
                    <p><?= htmlspecialchars($produit['cadeau']) ?> offert avec cet article</p>
                </div>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="panier_controleur.php?id=<?= $produit['id'] ?>" class="produit-btn-panier">
                    🛒 Ajouter au panier
                </a>
            <?php else: ?>
                <a href="login_controleur.php" class="produit-btn-panier produit-btn-login">
                    🔒 Connectez-vous pour acheter
                </a>
            <?php endif; ?>

            <a href="index.php" class="produit-retour">← Retour à la boutique</a>

        </div>
    </div>

    <?php if (isset($similaires) && $similaires instanceof PDOStatement): ?>
    <div class="similaires-section">
        <div class="zellige-divider" style="opacity:.4;margin-bottom:40px"></div>
        <h2 class="section-title" style="padding:0 32px;margin-bottom:24px">Vous aimerez aussi</h2>
        <div class="products-grid" style="padding:0 32px 48px">
            <?php
            $count = 0;
            while ($s = $similaires->fetch(PDO::FETCH_ASSOC)):
                if ($s['id'] == $produit['id']) continue;
                if ($count >= 4) break;
                $count++;
            ?>
            <div class="prod-card">
                <div class="prod-img-wrap">
                    <img src="images/<?= htmlspecialchars($s['image']) ?>"
                         alt="<?= htmlspecialchars($s['nom']) ?>"
                         onerror="this.src='https://via.placeholder.com/400x533/FAF6EE/8B4513?text=Artisanat'">
                    <div class="card-overlay">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="panier_controleur.php?id=<?= $s['id'] ?>" class="btn-ajouter">🛒 Ajouter au panier</a>
                        <?php else: ?>
                            <a href="login_controleur.php" class="btn-ajouter">🔒 Se connecter</a>
                        <?php endif; ?>
                        <a href="index.php?id=<?= $s['id'] ?>" class="btn-favori">Voir le produit</a>
                    </div>
                </div>
                <div class="prod-info">
                    <div class="prod-categorie"><?= htmlspecialchars($s['type_produit'] ?? '') ?></div>
                    <h3 class="prod-nom">
                        <a href="index.php?id=<?= $s['id'] ?>" style="text-decoration:none;color:inherit;">
                            <?= htmlspecialchars($s['nom']) ?>
                        </a>
                    </h3>
                    <div class="prod-prix-wrap">
                        <span class="prod-prix"><?= number_format($s['prix'], 2, ',', ' ') ?> DH</span>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php include 'vue_reviews.php'; ?>

</div>

<script>
function choisirCouleur(el) {
    document.querySelectorAll('.couleur-dot').forEach(function(d){ d.classList.remove('selected'); });
    el.classList.add('selected');
    var label = document.getElementById('couleur-choisie');
    label.textContent = '— ' + el.getAttribute('data-nom');
    label.style.display = 'inline';
}

function choisirTaille(el) {
    document.querySelectorAll('.taille-btn').forEach(function(b){ b.classList.remove('selected'); });
    el.classList.add('selected');
    var label = document.getElementById('taille-choisie');
    label.textContent = '— ' + el.getAttribute('data-taille');
    label.style.display = 'inline';
}
</script>

<?php endif; ?>