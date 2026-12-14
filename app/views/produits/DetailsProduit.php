<?php
require_once __DIR__ . '/../partials/icons.php';

$isBackofficeView = AuthController::can('dashboard.view') && (($_GET['view'] ?? '') !== 'storefront');
?>

<?php if ($isBackofficeView): ?>
  <?php
    $pageTitle = $produit === null ? 'Produit introuvable' : $produit['nom'];
    $pageSubtitle = $produit === null ? 'La fiche demandée n’existe pas ou a été archivée.' : 'Fiche détaillée du produit.';
    $activeNav = 'produits';
    $pageActionsHtml = '<a class="admin-btn admin-btn-outline" href="/produits">' . kv_icon('arrow-left', 'kv-icon kv-icon-sm') . '<span>Retour aux produits</span></a>';

    include __DIR__ . '/../partials/admin_layout_start.php';
  ?>

  <?php if ($produit === null): ?>
    <section class="admin-card">
      <div class="admin-card-body">
        <div class="admin-empty">
          <div class="admin-empty-icon"><?= kv_icon('products') ?></div>
          <h2 style="margin: 0 0 8px; font-size: 18px; color: var(--kv-ink);">Produit introuvable</h2>
          <p style="margin: 0 0 16px;">Ce produit n’est plus disponible dans le catalogue.</p>
          <a class="admin-btn admin-btn-primary" href="/produits">Revenir au catalogue</a>
        </div>
      </div>
    </section>
  <?php else: ?>
    <section class="admin-card">
      <div class="admin-card-body">
        <div class="admin-detail-grid">
          <div class="admin-detail-img-wrap">
            <img
              src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
          </div>

          <div>
            <span class="kv-badge kv-badge-brand" style="margin-bottom: 10px;">
              <?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <h2 style="font-family: var(--kv-font-display); font-size: 26px; margin: 0 0 10px; color: var(--kv-ink);">
              <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p class="kv-num" style="font-size: 24px; font-weight: 800; color: var(--kv-ink); margin: 0 0 16px;">
              <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar
            </p>
            <p style="color: var(--kv-ink-2); line-height: 1.65; margin: 0 0 24px;">
              <?= htmlspecialchars($produit['description'] ?? 'Aucune description renseignée.', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="admin-table-actions">
              <?php if (AuthController::can('orders.create')): ?>
                <a class="admin-btn admin-btn-brand" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">
                  <?= kv_icon('cart', 'kv-icon kv-icon-sm') ?>
                  <span>Commander</span>
                </a>
              <?php endif; ?>
              <?php if (AuthController::can('products.update')): ?>
                <a class="admin-btn admin-btn-outline" href="/modifierProduit/<?= (int) $produit['id'] ?>">
                  <?= kv_icon('edit', 'kv-icon kv-icon-sm') ?>
                  <span>Modifier</span>
                </a>
              <?php endif; ?>
              <?php if (AuthController::can('products.delete')): ?>
                <form
                  class="d-inline"
                  method="post"
                  action="/supprimerProduit/<?= (int) $produit['id'] ?>"
                  data-prevent-double-submit
                  onsubmit="return confirm('Mettre ce produit à la corbeille ?');">
                  <button class="admin-btn admin-btn-outline-danger" type="submit">
                    <?= kv_icon('trash', 'kv-icon kv-icon-sm') ?>
                    <span>Mettre à la corbeille</span>
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>

<?php else: ?>
  <?php
    $pageTitle = $produit === null ? 'Produit introuvable' : $produit['nom'];
    $activeStoreNav = 'produits';
    $backHref = ($_GET['view'] ?? '') === 'storefront' ? '/produits?view=storefront' : '/produits';
    include __DIR__ . '/../partials/storefront_layout_start.php';
  ?>

  <section class="eiser-page-banner">
    <div class="store-container eiser-page-banner-inner">
      <div>
        <h1><?= $produit === null ? 'Produit introuvable' : 'Fiche produit' ?></h1>
        <p><?= $produit === null ? 'Ce modèle n’est plus disponible.' : htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      <div class="eiser-breadcrumb">
        <a href="<?= htmlspecialchars($backHref, ENT_QUOTES, 'UTF-8') ?>">Boutique</a>
        <span>/</span>
        <span><?= $produit === null ? 'Introuvable' : htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </div>
  </section>

  <section class="eiser-section">
    <div class="store-container">
      <?php if ($produit === null): ?>
        <div class="eiser-card" style="text-align: center; padding: 48px 24px;">
          <h2 style="margin: 0 0 10px; color: #2a2a2a;">Produit introuvable</h2>
          <p style="color: #797979; margin: 0 0 22px;">Le produit demandé n’existe pas ou a été retiré du catalogue.</p>
          <a class="eiser-btn eiser-btn-primary" href="<?= htmlspecialchars($backHref, ENT_QUOTES, 'UTF-8') ?>">Retour à la boutique</a>
        </div>
      <?php else: ?>
        <article class="eiser-detail-grid">
          <div class="eiser-detail-gallery">
            <img
              src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
              alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
          </div>

          <div class="eiser-detail-info">
            <span class="kv-badge kv-badge-brand"><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></span>
            <h1><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="eiser-detail-price kv-num"><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</p>

            <ul class="eiser-detail-meta">
              <li><strong>Catégorie :</strong> <?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></li>
              <li><strong>Disponibilité :</strong> <span style="color: var(--kv-brand-dark); font-weight: 600;">En stock</span></li>
            </ul>

            <p class="eiser-detail-desc">
              <?= htmlspecialchars($produit['description'] ?? 'Modèle sélectionné de la collection KitroVarotra.', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="eiser-detail-actions">
              <a class="eiser-btn eiser-btn-outline" href="<?= htmlspecialchars($backHref, ENT_QUOTES, 'UTF-8') ?>">
                <?= kv_icon('arrow-left', 'kv-icon kv-icon-sm') ?>
                <span>Retour aux produits</span>
              </a>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/storefront_layout_end.php'; ?>
<?php endif; ?>
