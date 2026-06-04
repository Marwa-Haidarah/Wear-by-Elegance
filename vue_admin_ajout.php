<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css_ajout.css">
    <title>Ajouter Produit</title>
</head>
<body>
  <div class="form-wrapper">

    <div style="margin-bottom:16px;">
      <a href="Admin_dashboard_controleur.php"
         style="display:inline-flex;align-items:center;gap:8px;
                color:#7a6a55;font-size:0.72rem;letter-spacing:2px;
                text-transform:uppercase;text-decoration:none;transition:color .2s;">
        ← Retour au dashboard
      </a>
    </div>

    <div class="form-header">
      <div class="ornement">
        <div class="ligne"></div>
        <div class="losange"></div>
        <div class="ligne droite"></div>
      </div>
      <h1>Ajouter un <span>Produit</span></h1>
      <p>Boutique Artisanale</p>
    </div>

    <div class="form-card">
      <?php if(isset($erreur)) echo '<div class="erreur">'.$erreur.'</div>'; ?>

      <form action="Admin_ajout_controleur.php" method="POST" enctype="multipart/form-data">

        <div class="champ-groupe">
          <label>Nom du produit</label>
          <input type="text" name="nom" placeholder="Ex: Jellaba brodée..." required>
        </div>

        <div class="champ-ligne">
          <div class="champ-groupe">
            <label>Prix (MAD)</label>
            <input type="number" step="0.01" name="prix" placeholder="0.00" required>
          </div>
          <div class="champ-groupe">
            <label>Genre</label>
            <select name="genre" required>
              <option value="homme">Homme</option>
              <option value="femme">Femme</option>
              <option value="garcon">Garçon</option>
              <option value="fille">Fille</option>
            </select>
          </div>
        </div>

        <div class="champ-groupe">
          <label>
            Catégorie
            <span id="ai-badge" style="display:none;margin-left:8px;background:#2D5A27;color:#F0E0B0;
              font-size:0.6rem;padding:3px 10px;border-radius:20px;letter-spacing:1px;vertical-align:middle;">
              ✦ Suggérée par IA
            </span>
          </label>
          <select name="type_produit" id="select-categorie" required>
            <option value="jelaba">Jelaba</option>
            <option value="kaftan">Kaftan</option>
            <option value="jabador">Jabador</option>
            <option value="belgha">Belgha</option>
            <option value="cherbil">Cherbil</option>
            <option value="bijoux">Bijoux</option>
          </select>
        </div>

        <!-- CADEAU -->
        <div class="separateur"><span>Cadeau inclus</span></div>

        <div class="champ-groupe">
          <label>Cadeau offert avec ce produit <span style="color:#aaa;font-weight:400">(optionnel)</span></label>
          <select name="cadeau" id="selectCadeau">
            <option value="">— Aucun cadeau —</option>
            <option value="Savons Beldi de Meknès">🧼 Savons Beldi de Meknès</option>
            <option value="Sachet Ras El Hanout">🌿 Sachet Ras El Hanout</option>
            <option value="Porte-clé Cuir de Fès">🔑 Porte-clé Cuir de Fès</option>
            <option value="Bougie Argan">🕯️ Bougie à l'huile d'Argan</option>
            <option value="Pochette brodée">🎀 Pochette brodée main</option>
          </select>
        </div>

        <div class="champ-groupe">
          <label>Ou saisir un cadeau personnalisé</label>
          <input type="text" name="cadeau_custom" id="inputCadeau"
                 placeholder="Ex: Bracelet berbère offert…"
                 oninput="syncCadeau(this.value)">
          <small style="color:#aaa;font-size:0.75rem;margin-top:4px;display:block">
            Si rempli, ce champ remplace la sélection ci-dessus.
          </small>
        </div>

        <div class="separateur"><span>Image & Classification IA</span></div>

        <div class="champ-groupe">
          <label>Image du produit</label>

          <div id="ai-zone" style="display:none;margin-bottom:12px;padding:14px 16px;
               background:#1a3d16;border-radius:4px;align-items:center;gap:12px;">
            <span style="font-size:1.4rem;">🤖</span>
            <div>
              <div style="color:#F0E0B0;font-size:0.72rem;letter-spacing:1.5px;text-transform:uppercase;font-weight:700;">
                Analyse IA en cours…
              </div>
              <div id="ai-result" style="color:#ccc;font-size:0.8rem;margin-top:2px;"></div>
            </div>
          </div>

          <div id="img-preview-wrap" style="display:none;margin-bottom:12px;">
            <img id="img-preview" src="" alt="Aperçu"
                 style="max-width:160px;border-radius:6px;border:1px solid #ccc;
                        animation:fadeInScale .35s ease both;">
          </div>

          <label class="file-label">
            <span class="file-icone">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M4 16l4-4 4 4 4-6 4 6M3 20h18M3 4h18v16H3z" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <span class="file-texte" id="file-texte-label">
              <strong>Choisir une image</strong>
              JPG, PNG, WEBP — la catégorie sera détectée automatiquement
            </span>
            <input type="file" name="image" id="input-image" accept="image/*" required>
          </label>
        </div>

        <div class="separateur"><span>Confirmation</span></div>

        <button type="submit" name="valider_ajout" class="btn-ajout">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
          </svg>
          Ajouter le produit
        </button>

      </form>
    </div>
  </div>

  <style>
  @keyframes fadeInScale {
    from { opacity:0; transform:scale(.92); }
    to   { opacity:1; transform:scale(1); }
  }
  </style>

  <script>
  document.getElementById('input-image').addEventListener('change', function() {
      var file = this.files[0];
      if (!file) return;

      var reader = new FileReader();
      reader.onload = function(e) {
          var wrap = document.getElementById('img-preview-wrap');
          var img  = document.getElementById('img-preview');
          img.src  = e.target.result;
          wrap.style.display = 'block';
          document.getElementById('file-texte-label').innerHTML =
              '<strong>' + file.name + '</strong><br><small style="color:#aaa">Cliquer pour changer</small>';
      };
      reader.readAsDataURL(file);

      var aiZone   = document.getElementById('ai-zone');
      var aiResult = document.getElementById('ai-result');
      var aiBadge  = document.getElementById('ai-badge');

      aiZone.style.display = 'flex';
      aiResult.textContent = 'Analyse de l\'image en cours…';
      aiBadge.style.display = 'none';

      var formData = new FormData();
      formData.append('image', file);

      fetch('classifier_ai.php', { method: 'POST', body: formData })
      .then(function(r) { return r.json(); })
      .then(function(data) {
          if (data.categorie) {
              var select = document.getElementById('select-categorie');
              for (var i = 0; i < select.options.length; i++) {
                  if (select.options[i].value === data.categorie) {
                      select.selectedIndex = i;
                      break;
                  }
              }
              aiResult.textContent = '✅ Catégorie détectée : ' + data.categorie;
              aiResult.style.color = '#C5A059';
              aiBadge.style.display = 'inline';
          } else {
              aiResult.textContent = '⚠️ Impossible de détecter — choisissez manuellement';
              aiResult.style.color = '#C4845A';
          }
      })
      .catch(function() {
          aiResult.textContent = '⚠️ Erreur réseau — choisissez manuellement';
          aiResult.style.color = '#C4845A';
      });
  });

  function syncCadeau(val) {
      if (val.trim() !== '') document.getElementById('selectCadeau').value = '';
  }
  document.getElementById('selectCadeau').addEventListener('change', function() {
      if (this.value !== '') document.getElementById('inputCadeau').value = '';
  });
  </script>
</body>
</html>