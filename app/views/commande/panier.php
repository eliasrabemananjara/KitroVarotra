<?php
require_once __DIR__ . '/../partials/icons.php';

$isBackofficeView = AuthController::can('dashboard.view');
?>

<?php if ($isBackofficeView): ?>
  <?php
    $pageTitle = 'Votre panier';
    $pageSubtitle = 'Vérifiez les articles sélectionnés et confirmez la commande client.';
    $activeNav = 'panier';
    $pageActionsHtml = '<a class="admin-btn admin-btn-outline" href="/produits">' . kv_icon('plus', 'kv-icon kv-icon-sm') . '<span>Ajouter un produit</span></a>';

    include __DIR__ . '/../partials/admin_layout_start.php';
  ?>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <section class="admin-card">
      <div class="admin-card-body">
        <div class="admin-empty" role="status">
          <div class="admin-empty-icon"><?= kv_icon('cart') ?></div>
          <p style="margin: 0 0 14px;">Votre panier est vide.</p>
          <a class="admin-btn admin-btn-primary" href="/produits">Parcourir les produits</a>
        </div>
      </div>
    </section>
  <?php else: ?>
    <section class="admin-card">
      <div class="admin-card-header">
        <h2 class="admin-card-title">Articles du panier</h2>
        <span class="kv-badge kv-badge-brand kv-num">Total : <?= number_format($total, 0, ',', ' ') ?> Ar</span>
      </div>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Produit</th>
              <th>Prix unitaire</th>
              <th>Quantité</th>
              <th>Sous-total</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td class="admin-cell-primary"><?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="kv-num"><?= number_format($item['prix'], 0, ',', ' ') ?> Ar</td>
                <td class="kv-num"><?= (int) $item['quantite'] ?></td>
                <td class="admin-cell-primary kv-num"><?= number_format($item['sousTotal'], 0, ',', ' ') ?> Ar</td>
                <td>
                  <form method="post" action="/panier/supprimer" data-prevent-double-submit>
                    <input type="hidden" name="idProduit" value="<?= (int) $item['id'] ?>">
                    <button class="admin-btn admin-btn-outline-danger admin-btn-sm" type="submit">Retirer</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="3">Total</th>
              <th colspan="2" class="kv-num"><?= number_format($total, 0, ',', ' ') ?> Ar</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>

    <?php if ($canConfirm): ?>
      <section class="admin-card admin-form-narrow">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Informations du client</h2>
        </div>
        <div class="admin-card-body">
          <form method="post" action="/commande/confirmer" data-prevent-double-submit>
            <div class="admin-field">
              <label class="form-label" for="nom">Nom</label>
              <input
                class="form-control <?= !empty($fieldErrors['nom']) ? 'is-invalid' : '' ?>"
                id="nom"
                name="nom"
                minlength="2"
                maxlength="100"
                value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                required
              >
              <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="admin-field">
              <label class="form-label" for="contact">Contact</label>
              <input
                class="form-control <?= !empty($fieldErrors['contact']) ? 'is-invalid' : '' ?>"
                id="contact"
                name="contact"
                maxlength="100"
                value="<?= htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') ?>"
                required
              >
              <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>
            <div class="admin-form-actions">
              <button class="admin-btn admin-btn-success" type="submit">
                <?= kv_icon('check', 'kv-icon kv-icon-sm') ?>
                <span>Confirmer la commande</span>
              </button>
            </div>
          </form>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>

  <?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>

<?php else: ?>
  <?php
    $pageTitle = 'Panier';
    $activeStoreNav = 'panier';
    include __DIR__ . '/../partials/storefront_layout_start.php';
  ?>

  <section class="eiser-page-banner">
    <div class="store-container eiser-page-banner-inner">
      <div>
        <h1>Votre panier</h1>
        <p>Vérifiez vos articles avant de valider votre commande.</p>
      </div>
      <div class="eiser-breadcrumb">
        <a href="/produits">Boutique</a>
        <span>/</span>
        <span>Panier</span>
      </div>
    </div>
  </section>

  <section class="eiser-section">
    <div class="store-container">
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <?php if (empty($items)): ?>
        <div class="eiser-card" style="text-align: center; padding: 48px 24px;">
          <h2 style="margin: 0 0 10px; color: #2a2a2a;">Votre panier est vide</h2>
          <p style="color: #797979; margin: 0 0 22px;">Découvrez notre catalogue de chaussures pour ajouter des articles.</p>
          <a class="eiser-btn eiser-btn-primary" href="/produits">Explorer la boutique</a>
        </div>
      <?php else: ?>
        <div class="eiser-table-wrap">
          <table class="eiser-table">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                  <td class="kv-num"><?= number_format($item['prix'], 0, ',', ' ') ?> Ar</td>
                  <td class="kv-num"><?= (int) $item['quantite'] ?></td>
                  <td class="kv-num"><strong><?= number_format($item['sousTotal'], 0, ',', ' ') ?> Ar</strong></td>
                  <td>
                    <form method="post" action="/panier/supprimer" data-prevent-double-submit>
                      <input type="hidden" name="idProduit" value="<?= (int) $item['id'] ?>">
                      <button class="eiser-btn eiser-btn-danger-outline eiser-btn-sm" type="submit">Retirer</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3">Total de la commande</th>
                <th colspan="2" class="kv-num" style="color: var(--kv-brand-dark);"><?= number_format($total, 0, ',', ' ') ?> Ar</th>
              </tr>
            </tfoot>
          </table>
        </div>

        <?php if ($canConfirm): ?>
          <section class="eiser-card" style="max-width: 640px;">
            <h2 style="font-family: var(--kv-font-display); font-size: 20px; margin: 0 0 18px; color: #2a2a2a;">
              Informations du client
            </h2>
            <form method="post" action="/commande/confirmer" data-prevent-double-submit>
              <div style="margin-bottom: 16px;">
                <label class="form-label" for="nom">Nom</label>
                <input
                  class="form-control <?= !empty($fieldErrors['nom']) ? 'is-invalid' : '' ?>"
                  id="nom"
                  name="nom"
                  minlength="2"
                  maxlength="100"
                  value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                  required
                >
                <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div style="margin-bottom: 20px;">
                <label class="form-label" for="contact">Contact</label>
                <input
                  class="form-control <?= !empty($fieldErrors['contact']) ? 'is-invalid' : '' ?>"
                  id="contact"
                  name="contact"
                  maxlength="100"
                  value="<?= htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') ?>"
                  required
                >
                <div class="invalid-feedback"><?= htmlspecialchars($fieldErrors['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <button class="eiser-btn eiser-btn-primary" type="submit">
                <?= kv_icon('check', 'kv-icon kv-icon-sm') ?>
                <span>Confirmer la commande</span>
              </button>
            </form>
          </section>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/storefront_layout_end.php'; ?>
<?php endif; ?>
