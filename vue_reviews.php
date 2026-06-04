<?php
if (!function_exists('getReviews')) {
    function getReviews($db, $produit_id) {
        return [];
    }
}

$produit_id = $produit['id'] ?? ($_GET['id'] ?? null);
if (!isset($produit)) {
    $produit = ['id' => $produit_id];
}
$db_conn = $db ?? $GLOBALS['db'] ?? null;
$stats   = $produit_id ? getAverage($db_conn, $produit_id) : ['moyenne' => 0, 'total' => 0];
$reviews = $produit_id ? getReviews($db_conn, $produit_id) : [];
?>

<link rel="stylesheet" href="style_vue_reviews.css">

<div class="reviews-section">
    <h3>Avis clients</h3>

    <?php if ($stats['total'] > 0): ?>
    <div class="review-stats">
        <span class="moyenne"><?= $stats['moyenne'] ?> ⭐</span>
        <span class="total"><?= $stats['total'] ?> avis</span>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="review-form">
        <div class="review-form-title">Laisser un avis</div>
        <form method="POST" action="index.php?id=<?= $produit_id ?>">
            <input type="hidden" name="action" value="add_review">
            <div class="review-form-row">
                <select name="note" required>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>"><?= str_repeat('⭐', $i) ?></option>
                    <?php endfor; ?>
                </select>
                <textarea name="commentaire" placeholder="Votre avis..." required></textarea>
                <button type="submit">Envoyer</button>
            </div>
        </form>
    </div>
    <?php else: ?>
        <p class="review-empty">
            <a href="login_controleur.php" style="color:var(--bord);">Connectez-vous</a> pour laisser un avis
        </p>
    <?php endif; ?>

    <?php if (empty($reviews)): ?>
        <p class="review-empty">Aucun avis pour le moment.</p>
    <?php else: ?>
        <?php foreach ($reviews as $r): ?>
        <div class="review-card">
            <div class="review-card-header">
                <div>
                    <span class="review-card-user"><?= htmlspecialchars($r['user_nom']) ?></span>
                    <span class="review-card-note"><?= str_repeat('⭐', $r['note']) ?></span>
                </div>
                <div>
                    <span class="review-card-date"><?= date('d/m/Y', strtotime($r['date_creation'])) ?></span>
                    <?php if ($_SESSION['user_id'] == $r['user_id']): ?>
                        <a href="index.php?id=<?= $produit['id'] ?>&delete_review=<?= $r['id'] ?>" class="review-delete">🗑️</a>
                    <?php endif; ?>
                </div>
            </div>
            <p><?= htmlspecialchars($r['commentaire']) ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>