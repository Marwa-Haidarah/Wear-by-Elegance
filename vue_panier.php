<?php
session_start();
require_once 'connexionDB.php';
require_once 'produit.php';

$db = connecttobd();
$produitModel = new Produit($db);
$produits_panier = [];
$total_general = 0;

if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $id => $qte) {
        $p = $produitModel->getProduitById($id);
        if ($p) {
            $sous_total = $p['prix'] * $qte;
            $total_general += $sous_total;
            $produits_panier[] = [
                'id'         => $p['id'],
                'nom'        => $p['nom'],
                'prix'       => $p['prix'],
                'image'      => $p['image'],
                'qte'        => $qte,
                'sous_total' => $sous_total
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier — E-STORE ART</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="panier-page">

    <!-- TITRE -->
    <div class="panier-header">
        <h1 class="section-title">Mon Panier</h1>
        <p class="products-count"><?= count($produits_panier) ?> article(s)</p>
    </div>

    <?php if (empty($produits_panier)): ?>

        <div class="panier-vide">
            <div style="font-size:4rem;margin-bottom:20px;">🛒</div>
            <h2 style="font-family:'Playfair Display',serif;margin-bottom:12px;">Votre panier est vide</h2>
            <p style="color:var(--gris);margin-bottom:28px;">Découvrez notre collection d'artisanat marocain</p>
            <a href="index.php" class="produit-btn-panier" style="display:inline-block;width:auto;padding:14px 40px;">
                Retour à la boutique
            </a>
        </div>

    <?php else: ?>

        <div class="panier-grid">

                        <div class="panier-articles">
                <?php foreach ($produits_panier as $item): ?>
                <div class="panier-ligne">
                    <img src="images/<?= htmlspecialchars($item['image']) ?>"
                         alt="<?= htmlspecialchars($item['nom']) ?>"
                         onerror="this.src='https://via.placeholder.com/80x107/FAF6EE/8B4513?text=Art'">
                    <div class="panier-ligne-info">
                        <h3><?= htmlspecialchars($item['nom']) ?></h3>
                        <p class="prod-categorie">Quantité : <?= $item['qte'] ?></p>
                        <p style="font-size:1rem;font-weight:700;color:var(--encre);margin-top:4px;">
                            <?= number_format($item['prix'], 2, ',', ' ') ?> DH / unité
                        </p>
                    </div>
                    <div class="panier-ligne-total">
                        <span><?= number_format($item['sous_total'], 2, ',', ' ') ?> DH</span>
                        <a href="panier_controleur.php?id=<?= $item['id'] ?>&action=supprimer"
                           class="panier-suppr">✕ Retirer</a>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="panier-total-ligne">
                    <span>Total</span>
                    <span><?= number_format($total_general, 2, ',', ' ') ?> DH</span>
                </div>
            </div>

            <div class="panier-form">
                <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;margin-bottom:20px;color:var(--encre);">
                    📍 Livraison & Paiement
                </h2>

                <form action="valider_commande_controleur.php" method="POST">

                    <div class="champ-groupe" style="margin-bottom:16px;">
                        <label style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gris);display:block;margin-bottom:8px;">
                            Adresse de livraison
                        </label>
                        <textarea name="adresse" rows="3" required
                            style="width:100%;border:1px solid #ddd;padding:10px;font-family:'Cormorant Garamond',serif;font-size:0.95rem;resize:vertical;border-radius:2px;"></textarea>
                    </div>

                    <div class="champ-groupe" style="margin-bottom:20px;">
                        <label style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;color:var(--gris);display:block;margin-bottom:8px;">
                            Téléphone
                        </label>
                        <input type="text" name="telephone" required
                            style="width:100%;border:1px solid #ddd;padding:10px;font-family:'Cormorant Garamond',serif;font-size:0.95rem;border-radius:2px;">
                    </div>

                    <div style="background:#f0f7ee;border-left:3px solid var(--vert);padding:16px;border-radius:2px;margin-bottom:24px;">
                        <label style="display:flex;align-items:center;gap:10px;cursor:pointer;">
                            <input type="radio" name="paiement" value="livraison" checked>
                            <div>
                                <strong style="font-size:0.85rem;color:var(--vert-imperial);">
                                    💵 Paiement à la livraison
                                </strong>
                                <p style="font-size:0.75rem;color:var(--gris);margin-top:2px;">
                                    Vous payez en espèces à la réception de votre colis
                                </p>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="produit-btn-panier" style="border:none;width:100%;font-size:0.8rem;">
                        ✦ Confirmer la commande — <?= number_format($total_general, 2, ',', ' ') ?> DH
                    </button>

                </form>

                <a href="index.php" class="produit-retour" style="margin-top:16px;display:block;">
                    ← Continuer mes achats
                </a>
            </div>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
