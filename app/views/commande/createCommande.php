<?php
require_once __DIR__ . '/../partials/icons.php';

$isBackofficeView = AuthController::can('dashboard.view');
?>

<?php if ($isBackofficeView): ?>
  <?php
    $pageTitle = 'Ajouter au panier';
    $pageSubtitle = 'Choisissez la quantité souhaitée pour ce produit.';
    $activeNav = 'panier';
    $pageActionsHtml = '<a class="admin-btn admin-btn-outline" href="/produits">' . kv_icon('arrow-left', 'kv-icon kv-icon-sm') . '<span>Catalogue</span></a>';

    include __DIR__ . '/../partials/admin_layout_start.php';
  ?>

  <section class="admin-card admin-form-narrow">
    <div class="admin-card-header">
      <h2 class="admin-card-title"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
      <span class="kv-badge kv-badge-brand kv-num"><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar</span>
    </div>
    <div class="admin-card-body">
      <?php if (!empty($produit['description'])): ?>
        <p style="color: var(--kv-ink-muted); margin-top: 0;"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>

      <form method="post" action="/panier/ajouter" data-prevent-double-submit>
        <input type="hidden" name="idProduit" value="<?= (int) $produit['id'] ?>">
        <div class="admin-field">
          <label class="form-label" for="quantite">Quantité</label>
          <input
            class="form-control kv-num <?= !empty($erreurQuantite) ? 'is-invalid' : '' ?>"
            id="quantite"
            name="quantite"
            type="number"
            min="1"
            step="1"
            value="<?= htmlspecialchars($quantite ?? '1', ENT_QUOTES, 'UTF-8') ?>"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($erreurQuantite ?? '', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <div class="admin-form-actions">
          <button class="admin-btn admin-btn-brand" type="submit">
            <?= kv_icon('cart', 'kv-icon kv-icon-sm') ?>
            <span>Ajouter au panier</span>
          </button>
          <a class="admin-btn admin-btn-outline" href="/panier">Voir le panier</a>
        </div>
      </form>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>

<?php else: ?>
  <?php
    $pageTitle = 'Ajouter au panier';
    $activeStoreNav = 'panier';
    include __DIR__ . '/../partials/storefront_layout_start.php';
  ?>

  <section class="eiser-page-banner">
    <div class="store-container eiser-page-banner-inner">
      <div>
        <h1>Ajouter au panier</h1>
        <p>Sélectionnez la quantité pour votre commande.</p>
      </div>
      <div class="eiser-breadcrumb">
        <a href="/produits">Boutique</a>
        <span>/</span>
        <span>Commander</span>
      </div>
    </div>
  </section>

  <section class="eiser-section">
    <div class="store-container" style="max-width: 680px;">
      <div class="eiser-card">
        <span class="kv-badge kv-badge-brand" style="margin-bottom: 10px;">Article sélectionné</span>
        <h2 style="font-family: var(--kv-font-display); font-size: 24px; margin: 0 0 8px; color: #2a2a2a;">
          <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <?php if (!empty($produit['description'])): ?>
          <p style="color: #797979; margin: 0 0 14px;"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <p class="eiser-detail-price kv-num" style="margin-bottom: 20px;"><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar</p>

        <form method="post" action="/panier/ajouter" data-prevent-double-submit>
          <input type="hidden" name="idProduit" value="<?= (int) $produit['id'] ?>">
          <div style="margin-bottom: 20px;">
            <label class="form-label" for="quantite">Quantité</label>
            <input
              class="form-control kv-num <?= !empty($erreurQuantite) ? 'is-invalid' : '' ?>"
              id="quantite"
              name="quantite"
              type="number"
              min="1"
              step="1"
              value="<?= htmlspecialchars($quantite ?? '1', ENT_QUOTES, 'UTF-8') ?>"
              required
            >
            <div class="invalid-feedback"><?= htmlspecialchars($erreurQuantite ?? '', ENT_QUOTES, 'UTF-8') ?></div>
          </div>
          <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            <button class="eiser-btn eiser-btn-primary" type="submit">
              <?= kv_icon('cart', 'kv-icon kv-icon-sm') ?>
              <span>Ajouter au panier</span>
            </button>
            <a class="eiser-btn eiser-btn-outline" href="/panier">Voir le panier</a>
          </div>
        </form>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/storefront_layout_end.php'; ?>
<?php endif; ?>
