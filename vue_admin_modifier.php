<!DOCTYPE html>
<?php
if (!isset($produit) || !is_array($produit)) {
    $produit = [
        'id'           => '',
        'nom'          => '',
        'image'        => '',
        'prix'         => '',
        'type_produit' => 'jelaba',
        'cadeau'       => '',
    ];
}
$cadeau_val = $produit['cadeau'] ?? '';
$cadeaux_predefs = [
    'Savons Beldi de Meknès',
    'Sachet Ras El Hanout',
    'Porte-clé Cuir de Fès',
    'Bougie Argan',
    'Pochette brodée',
];
$is_custom = $cadeau_val !== '' && !in_array($cadeau_val, $cadeaux_predefs);
?>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit - Admin</title>
    <link rel="stylesheet" href="css_ajout.css">
</head>
<body>
  <div class="form-wrapper">

    <!-- BOUTON RETOUR -->
    <div style="margin-bottom:16px;">
      <a href="Admin_dashboard_controleur.php"
         style="display:inline-flex;align-items:center;gap:8px;
                color:#7a6a55;font-size:0.72rem;letter-spacing:2px;
                text-transform:uppercase;text-decoration:none;
                transition:color .2s;">
        ← Retour au dashboard
      </a>
    </div>

    <div class="form-header">
      <div class="ornement">
        <div class="ligne"></div>
        <div class="losange"></div>
        <div class="ligne droite"></div>
      </div>
      <h1>Modifier le <span>Produit</span></h1>
      <p><?= htmlspecialchars($produit['nom']) ?></p>
    </div>

    <div class="form-card">

      <form action="Admin_modifier_controleur.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id"            value="<?= $produit['id'] ?>">
        <input type="hidden" name="ancienne_image" value="<?= $produit['image'] ?>">

        <!-- NOM -->
        <div class="champ-groupe">
          <label>Nom du produit</label>
          <input type="text" name="nom"
                 value="<?= htmlspecialchars($produit['nom']) ?>" required>
        </div>

        <!-- PRIX -->
        <div class="champ-ligne">
          <div class="champ-groupe">
            <label>Prix (MAD)</label>
            <input type="number" step="0.01" name="prix"
                   value="<?= $produit['prix'] ?>" required>
          </div>

          <!-- GENRE -->
          <div class="champ-groupe">
            <label>Genre</label>
            <select name="genre">
              <?php foreach (['homme'=>'Homme','femme'=>'Femme','garcon'=>'Garçon','fille'=>'Fille'] as $v => $l): ?>
                <option value="<?= $v ?>" <?= ($produit['genre'] ?? '') === $v ? 'selected' : '' ?>>
                  <?= $l ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- CATÉGORIE -->
        <div class="champ-groupe">
          <label>Catégorie</label>
          <select name="type_produit">
            <?php foreach (['jelaba'=>'Jelaba','kaftan'=>'Kaftan','jabador'=>'Jabador','belgha'=>'Belgha','cherbil'=>'Cherbil','bijoux'=>'Bijoux','blgha'=>'Blgha'] as $v => $l): ?>
              <option value="<?= $v ?>" <?= $produit['type_produit'] === $v ? 'selected' : '' ?>>
                <?= $l ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- ══ CADEAU ════════════════════════════════════════════ -->
        <div class="separateur"><span>Cadeau inclus</span></div>

        <div class="champ-groupe">
          <label>Cadeau offert avec ce produit
            <span style="color:#aaa;font-weight:400">(optionnel)</span>
          </label>
          <select name="cadeau" id="selectCadeau">
            <option value="">— Aucun cadeau —</option>
            <?php
            $icones = [
              'Savons Beldi de Meknès'  => '🧼',
              'Sachet Ras El Hanout'    => '🌿',
              'Porte-clé Cuir de Fès'   => '🔑',
              'Bougie Argan'            => '🕯️',
              'Pochette brodée'         => '🎀',
            ];
            foreach ($icones as $val => $ico):
              $selected = (!$is_custom && $cadeau_val === $val) ? 'selected' : '';
            ?>
              <option value="<?= $val ?>" <?= $selected ?>>
                <?= $ico ?> <?= $val ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="champ-groupe">
          <label>Ou saisir un cadeau personnalisé</label>
          <input type="text" name="cadeau_custom" id="inputCadeau"
                 placeholder="Ex: Bracelet berbère offert…"
                 value="<?= $is_custom ? htmlspecialchars($cadeau_val) : '' ?>"
                 oninput="syncCadeau(this.value)">
          <small style="color:#aaa;font-size:0.75rem;margin-top:4px;display:block">
            Si rempli, ce champ remplace la sélection ci-dessus.
          </small>
        </div>
        <!-- ═══════════════════════════════════════════════════════ -->

        <!-- IMAGE ACTUELLE -->
        <div class="champ-groupe">
          <label>Image actuelle</label>
          <?php if (!empty($produit['image'])): ?>
            <img src="images/<?= htmlspecialchars($produit['image']) ?>"
                 style="width:100px;border-radius:4px;margin-bottom:10px;display:block">
          <?php endif; ?>

          <label class="file-label">
            <span class="file-icone">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 16l4-4 4 4 4-6 4 6M3 20h18M3 4h18v16H3z"
                      stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <span class="file-texte">
              <strong>Changer l'image</strong>
              JPG, PNG, WEBP — optionnel
            </span>
            <input type="file" name="image" accept="image/*">
          </label>
        </div>

        <div class="separateur"><span>Confirmation</span></div>

        <div style="display:flex;align-items:center;gap:16px">
          <button type="submit" name="valider_modif" class="btn-ajout">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Enregistrer les modifications
          </button>
          <a href="Admin_dashboard_controleur.php"
             style="color:#aaa;font-size:0.8rem;text-decoration:none;letter-spacing:1px">
            ✕ Annuler
          </a>
        </div>

      </form>
    </div>
  </div>

  <script>
  function syncCadeau(val) {
    if (val.trim() !== '') {
      document.getElementById('selectCadeau').value = '';
    }
  }
  document.getElementById('selectCadeau').addEventListener('change', function () {
    if (this.value !== '') {
      document.getElementById('inputCadeau').value = '';
    }
  });
  </script>
</body>
</html>