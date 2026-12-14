<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = $formTitle;
$pageSubtitle = 'Renseignez les informations du modèle et son visuel produit.';
$activeNav = $formAction === '/ajoutProduit' ? 'ajoutProduit' : 'produits';
$pageActionsHtml = '<a class="admin-btn admin-btn-outline" href="/produits">' . kv_icon('arrow-left', 'kv-icon kv-icon-sm') . '<span>Retour aux produits</span></a>';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<section class="admin-card admin-form-narrow">
  <div class="admin-card-header">
    <h2 class="admin-card-title"><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h2>
  </div>
  <div class="admin-card-body">
    <?php if (empty($categories)): ?>
      <div class="alert alert-warning" role="status">
        Aucune catégorie n'est disponible. Ajoutez une catégorie avant de créer un produit.
      </div>
    <?php else: ?>
      <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" data-prevent-double-submit>
        <div class="admin-grid-2">
          <div class="admin-field">
            <label class="form-label" for="idCategorie">Catégorie</label>
            <select
              id="idCategorie"
              name="idCategorie"
              class="form-select <?= !empty($errors['idCategorie']) ? 'is-invalid' : '' ?>"
              required>
              <option value="">Choisir une catégorie</option>
              <?php foreach ($categories as $categorie): ?>
                <option
                  value="<?= (int) $categorie['id'] ?>"
                  <?= (string) $values['idCategorie'] === (string) $categorie['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['idCategorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
          </div>

          <div class="admin-field">
            <label class="form-label" for="prix">Prix (Ar)</label>
            <input
              id="prix"
              name="prix"
              type="number"
              class="form-control kv-num <?= !empty($errors['prix']) ? 'is-invalid' : '' ?>"
              min="0.01"
              max="99999999.99"
              step="0.01"
              value="<?= htmlspecialchars($values['prix'], ENT_QUOTES, 'UTF-8') ?>"
              required>
            <div class="invalid-feedback"><?= htmlspecialchars($errors['prix'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
          </div>
        </div>

        <div class="admin-field">
          <label class="form-label" for="nom">Nom du produit</label>
          <input
            id="nom"
            name="nom"
            type="text"
            class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>"
            maxlength="100"
            value="<?= htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8') ?>"
            required>
          <div class="invalid-feedback"><?= htmlspecialchars($errors['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="admin-field">
          <label class="form-label" for="image">Image du produit</label>
          <input
            id="image"
            name="image"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            class="form-control <?= !empty($errors['image']) ? 'is-invalid' : '' ?>"
            <?= $imageRequired ? 'required' : '' ?>>
          <?php if (!empty($values['image'])): ?>
            <input
              type="hidden"
              name="currentImage"
              value="<?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>">
            <div style="display: flex; align-items: center; gap: 12px; margin-top: 10px;">
              <img
                class="admin-table-thumb"
                src="<?= htmlspecialchars('/assets/' . rawurlencode($values['image']), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($values['nom'] ?: 'Aperçu produit', ENT_QUOTES, 'UTF-8') ?>">
              <span class="form-text" style="margin: 0;">
                Image actuelle : <?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>
              </span>
            </div>
          <?php endif; ?>
          <div class="form-text">Formats JPEG, PNG ou WebP ; taille maximale : 5 Mo.</div>
          <div class="invalid-feedback"><?= htmlspecialchars($errors['image'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="admin-field">
          <label class="form-label" for="description">Description</label>
          <textarea class="form-control kv-textarea" id="description" name="description"><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="admin-form-actions">
          <button class="admin-btn admin-btn-primary" type="submit">
            <?= kv_icon('check', 'kv-icon kv-icon-sm') ?>
            <span><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></span>
          </button>
          <a class="admin-btn admin-btn-outline" href="/produits">Annuler</a>
        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
