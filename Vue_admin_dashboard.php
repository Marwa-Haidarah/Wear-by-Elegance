<?php
// Vue_admin_dashboard.php
if (!isset($db)) { $db = null; }
function safe_count_query($db, $sql) {
    if ($db instanceof PDO) {
        try { $result = $db->query($sql);
            if ($result !== false) return (int)$result->fetchColumn(); } catch (Throwable $e) {}}return 0;}
function safe_fetch_all($db, $sql) {
    if ($db instanceof PDO) {
        try {$result = $db->query($sql);
    if ($result !== false) return $result->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {} }
    return [];
}

if (!isset($chiffre_affaires)) { $chiffre_affaires = 0; }?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <title>Administration — Wear by Élégance</title>
    <link rel="stylesheet" href="style_admin.css">
    <link rel="stylesheet" href="style_admin_dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body>

<div class="admin-container">

    <div class="header-premium">
        <div class="header-text">
            <div class="header-boutique-name">Wear by <span>Élégance</span></div>
            <div class="header-slogan">صناعة يدوية أصيلة — L'artisanat authentique du Maroc</div>
            <h1>Tableau de bord Admin</h1>
        </div>
        <div class="header-deco"></div>
        <div style="position:relative;z-index:1;display:flex;flex-direction:column;gap:10px;align-items:flex-end;">
            <a href="admin_ajout_controleur.php" class="btn-add-main">✦ Ajouter un produit</a>
            <a href="index.php" class="btn-boutique">🏪 Voir la boutique</a>
            <a href="logout.php" class="btn-logout" onclick="return confirm('Voulez-vous vraiment vous déconnecter ?');">🚪 Déconnexion</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-number">
                <?php
                if (isset($liste_produits)) {
                    echo is_array($liste_produits) ? count($liste_produits) : (method_exists($liste_produits, 'rowCount') ? $liste_produits->rowCount() : "0");
                } else { echo "0"; }
                ?>
            </span>
            <p class="stat-label">Produits</p>
        </div>
        <div class="stat-card">
            <span class="stat-number">
                <?= number_format($chiffre_affaires, 0, ',', '.') ?> DH
            </span>
            <p class="stat-label">Chiffre d'affaires</p>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= safe_count_query($db, "SELECT COUNT(*) FROM visites") ?></span>
            <p class="stat-label">Visites totales</p>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= safe_count_query($db, "SELECT COUNT(*) FROM visites WHERE DATE(date_visite) = CURDATE()") ?></span>
            <p class="stat-label">Visites aujourd'hui</p>
        </div>
        <div class="stat-card">
            <span class="stat-number"><?= safe_count_query($db, "SELECT COUNT(DISTINCT pays) FROM visites WHERE pays IS NOT NULL") ?></span>
            <p class="stat-label">Pays visiteurs</p>
        </div>
    </div>

    <div class="chart-block" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:32px;">
        <div style="background:#1e1408;border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);padding:24px;">
            <h3 style="color:var(--or-pale);margin-bottom:16px;font-size:1rem;">📈 Visites — 7 jours</h3>
            <div style="height:150px;position:relative;"><canvas id="chartVisites"></canvas></div>
        </div>
        <div style="background:#1e1408;border:1px solid rgba(201,168,76,.2);border-radius:var(--radius);padding:24px;">
            <h3 style="color:var(--or-pale);margin-bottom:16px;font-size:1rem;">🌍 Par pays</h3>
            <div style="height:150px;position:relative;"><canvas id="chartPays"></canvas></div>
        </div>
    </div>

    <h2 style="font-family:'Cormorant Garamond',serif;color:var(--riad);font-size:1.3rem;margin-bottom:16px;">🏺 Gestion des produits</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($liste_produits)): ?>
                <?php foreach ($liste_produits as $p): ?>
                <tr>
                    <td><img src="images/<?= htmlspecialchars($p['image']) ?>" class="img-preview" style="width:40px;height:40px;object-fit:cover;border-radius:4px;"></td>
                    <td class="title"><?= htmlspecialchars($p['nom']) ?></td>
                    <td class="price"><?= number_format($p['prix'], 2) ?> DH</td>
                    <td><span class="badge-type"><?= htmlspecialchars($p['categorie'] ?? $p['type_produit'] ?? '') ?></span></td>
                    <td>
                        <a href="Admin_modifier_controleur.php?id=<?= $p['id'] ?>" class="btn-edit">✏️ Modifier</a>
                        <a href="Admin_delete_controleur.php?id=<?= $p['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer ce produit ?');">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5" class="empty">🏺 Aucun produit disponible</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-footer">
        © 2026 Wear by Élégance <span>✦</span> Administration <span>✦</span> Artisanat Marocain
    </div>
</div>

<div id="toast-admin"></div>

<script>
/* ── GRAPHIQUES ──────────────── */
<?php
$visites7j = safe_fetch_all($db, "SELECT DATE(date_visite) as jour, COUNT(*) as nb FROM visites WHERE date_visite >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) GROUP BY jour ORDER BY jour ASC");
$labels_jours = []; $data_jours = [];
foreach ($visites7j as $row) { $labels_jours[] = date('d/m', strtotime($row['jour'])); $data_jours[] = (int)$row['nb']; }

$pays_data = safe_fetch_all($db, "SELECT pays, COUNT(*) as nb FROM visites WHERE pays IS NOT NULL GROUP BY pays ORDER BY nb DESC LIMIT 6");
$labels_pays = []; $data_pays = [];
foreach ($pays_data as $row) { $labels_pays[] = $row['pays']; $data_pays[] = (int)$row['nb']; }
?>

new Chart(document.getElementById('chartVisites'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels_jours) ?>,
        datasets: [{ label:'Visites', data:<?= json_encode($data_jours) ?>, borderColor:'#C5A059', backgroundColor:'rgba(197,160,89,.15)', fill:true, tension:.4 }]
    },
    options: { maintainAspectRatio:false, plugins:{legend:{display:false}}, scales:{ x:{ticks:{color:'#888'}}, y:{ticks:{color:'#888'},beginAtZero:true} } }
});

new Chart(document.getElementById('chartPays'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($labels_pays) ?>,
        datasets: [{ data:<?= json_encode($data_pays) ?>, backgroundColor:['#C5A059','#2D5A27','#8B4513','#1a3d16','#C4845A','#F0E0B0'], borderWidth:0 }]
    },
    options: { maintainAspectRatio:false, plugins:{legend:{labels:{color:'#ccc'}}} }
});

/* ── TOAST ── */
<?php if (isset($_GET['success'])): ?>
(function(){
    var t = document.getElementById('toast-admin');
    t.textContent = '✅ Action effectuée avec succès !';
    t.classList.add('show');
    setTimeout(function(){ t.classList.remove('show'); }, 4000);})();<?php endif; ?>
</script>
</body></html>