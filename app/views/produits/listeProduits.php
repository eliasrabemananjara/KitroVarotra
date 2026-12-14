<?php
require_once __DIR__ . '/../partials/icons.php';

$sortUrl = static function (string $column) use ($search, $categoryId, $sort, $direction): string {
    $parameters = [
        'search' => $search,
        'sort' => $column,
        'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc'
    ];
    if ($categoryId !== null) {
        $parameters['category'] = $categoryId;
    }
    if (($_GET['view'] ?? '') === 'storefront') {
        $parameters['view'] = 'storefront';
    }

    return '?' . http_build_query($parameters);
};

$categoryUrl = static function (?int $catId) use ($search, $sort, $direction): string {
    $parameters = [
        'sort' => $sort,
        'direction' => $direction
    ];
    if ($search !== '') {
        $parameters['search'] = $search;
    }
    if ($catId !== null) {
        $parameters['category'] = $catId;
    }
    if (($_GET['view'] ?? '') === 'storefront') {
        $parameters['view'] = 'storefront';
    }

    return '/produits?' . http_build_query($parameters);
};

$isBackofficeView = AuthController::can('dashboard.view') && (($_GET['view'] ?? '') !== 'storefront');
?>

<?php if ($isBackofficeView): ?>
  <?php
    $pageTitle = 'Nos produits';
    $pageSubtitle = 'Catalogue complet des chaussures et gestion des fiches produits.';
    $activeNav = 'produits';
    $actions = '<a class="admin-btn admin-btn-outline" href="/produits?view=storefront">' . kv_icon('store', 'kv-icon kv-icon-sm') . '<span>Voir côté visiteur</span></a>';
    if (AuthController::can('products.create')) {
        $actions .= '<a class="admin-btn admin-btn-brand" href="/ajoutProduit">' . kv_icon('plus', 'kv-icon kv-icon-sm') . '<span>Ajouter un produit</span></a>';
    }
    $pageActionsHtml = $actions;

    include __DIR__ . '/../partials/admin_layout_start.php';
  ?>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <section class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Rechercher et filtrer</h2>
    </div>
    <div class="admin-card-body">
      <form class="admin-filter-grid" method="get" action="/produits" data-filter-form>
        <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
        <div class="col-span-6">
          <label class="form-label" for="search">Rechercher un produit</label>
          <input
            class="form-control"
            id="search"
            name="search"
            type="search"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Nom, description ou catégorie"
            data-debounce-search
          >
        </div>
        <div class="col-span-3">
          <label class="form-label" for="category">Catégorie</label>
          <select class="form-select" id="category" name="category" data-submit-on-change>
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $category): ?>
              <option
                value="<?= (int) $category['id'] ?>"
                <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
              ><?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-span-3 admin-filter-actions">
          <button class="admin-btn admin-btn-primary" type="submit">Rechercher</button>
          <a class="admin-btn admin-btn-outline" href="/produits">Effacer</a>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-header">
      <div>
        <h2 class="admin-card-title">Catalogue produits</h2>
        <p class="admin-card-subtitle"><?= count($produits) ?> produit(s) affiché(s)</p>
      </div>
    </div>
    <?php if (empty($produits)): ?>
      <div class="admin-card-body">
        <div class="admin-empty" role="status">
          <div class="admin-empty-icon"><?= kv_icon('products') ?></div>
          <p style="margin: 0;">Aucun produit ne correspond à ces critères.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th scope="col">Image</th>
              <th scope="col" aria-sort="<?= $sort === 'nom' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                <a href="<?= htmlspecialchars($sortUrl('nom'), ENT_QUOTES, 'UTF-8') ?>">Nom<?= $sort === 'nom' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
              </th>
              <th scope="col" aria-sort="<?= $sort === 'categorie' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                <a href="<?= htmlspecialchars($sortUrl('categorie'), ENT_QUOTES, 'UTF-8') ?>">Catégorie<?= $sort === 'categorie' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
              </th>
              <th scope="col" aria-sort="<?= $sort === 'prix' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                <a href="<?= htmlspecialchars($sortUrl('prix'), ENT_QUOTES, 'UTF-8') ?>">Prix<?= $sort === 'prix' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
              </th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($produits as $produit): ?>
              <tr>
                <td>
                  <a href="/detailsProduits/<?= (int) $produit['id'] ?>">
                    <img
                      class="admin-table-thumb"
                      src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
                      alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
                  </a>
                </td>
                <td class="admin-cell-primary"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><span class="kv-badge kv-badge-neutral"><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></span></td>
                <td class="admin-cell-primary kv-num"><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</td>
                <td class="text-nowrap">
                  <div class="admin-table-actions">
                    <a class="admin-btn admin-btn-outline admin-btn-sm" href="/detailsProduits/<?= (int) $produit['id'] ?>">Détail</a>
                    <?php if (AuthController::can('orders.create')): ?>
                      <a class="admin-btn admin-btn-primary admin-btn-sm" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">Commander</a>
                    <?php endif; ?>
                    <?php if (AuthController::can('products.update')): ?>
                      <a class="admin-btn admin-btn-outline admin-btn-sm" href="/modifierProduit/<?= (int) $produit['id'] ?>">Modifier</a>
                    <?php endif; ?>
                    <?php if (AuthController::can('products.delete')): ?>
                      <form
                        class="d-inline"
                        method="post"
                        action="/supprimerProduit/<?= (int) $produit['id'] ?>"
                        data-prevent-double-submit
                        onsubmit="return confirm('Mettre ce produit à la corbeille ?');">
                        <button class="admin-btn admin-btn-outline-danger admin-btn-sm" type="submit">Mettre à la corbeille</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>

<?php else: ?>
  <?php
    $pageTitle = 'Nos produits';
    $activeStoreNav = 'produits';
    include __DIR__ . '/../partials/storefront_layout_start.php';

    $isLandingView = $search === '' && $categoryId === null && empty($success) && empty($erreur);
    $heroImage = !empty($produits[0]['image']) ? $produits[0]['image'] : 'Basket urbaine.jpeg';
  ?>

  <?php if ($isLandingView): ?>
    <section class="eiser-hero">
      <div class="store-container eiser-hero-grid">
        <div>
          <span class="eiser-hero-eyebrow">Collection Chaussures</span>
          <h1 class="eiser-hero-title">Affirmez votre <span>style</span> à chaque pas</h1>
          <p class="eiser-hero-text">
            Découvrez notre sélection de chaussures pour homme, femme, enfant et sport. Des modèles conçus pour le confort quotidien et les grandes occasions.
          </p>
          <div class="eiser-hero-cta">
            <a class="eiser-btn eiser-btn-primary" href="#catalogue">
              <span>Découvrir le catalogue</span>
              <?= kv_icon('arrow-right', 'kv-icon kv-icon-sm') ?>
            </a>
            <?php if (!AuthController::isAuthenticated()): ?>
              <a class="eiser-btn eiser-btn-light-outline" href="/login">Se connecter</a>
            <?php elseif (AuthController::can('orders.create')): ?>
              <a class="eiser-btn eiser-btn-light-outline" href="/panier">Mon panier</a>
            <?php endif; ?>
          </div>
        </div>

        <div class="eiser-hero-showcase">
          <div class="eiser-hero-img-frame">
            <img
              src="<?= htmlspecialchars('/assets/' . rawurlencode($heroImage), ENT_QUOTES, 'UTF-8') ?>"
              alt="Collection KitroVarotra">
          </div>
        </div>
      </div>
    </section>

    <section class="eiser-features" aria-label="Engagements boutique">
      <div class="store-container eiser-features-grid">
        <article class="eiser-feature-box">
          <div class="eiser-feature-icon"><?= kv_icon('award') ?></div>
          <h2 class="eiser-feature-title">Qualité sélectionnée</h2>
          <p class="eiser-feature-desc">Cuir, toile et semelles durables pour tous les styles.</p>
        </article>
        <article class="eiser-feature-box">
          <div class="eiser-feature-icon"><?= kv_icon('truck') ?></div>
          <h2 class="eiser-feature-title">Commande simplifiée</h2>
          <p class="eiser-feature-desc">Ajoutez vos modèles au panier et confirmez en quelques clics.</p>
        </article>
        <article class="eiser-feature-box">
          <div class="eiser-feature-icon"><?= kv_icon('shield') ?></div>
          <h2 class="eiser-feature-title">Prix transparents</h2>
          <p class="eiser-feature-desc">Tarifs clairs affichés directement en Ariary (Ar).</p>
        </article>
        <article class="eiser-feature-box">
          <div class="eiser-feature-icon"><?= kv_icon('products') ?></div>
          <h2 class="eiser-feature-title">Toutes catégories</h2>
          <p class="eiser-feature-desc">Collections Homme, Femme, Enfant et Sport disponibles.</p>
        </article>
      </div>
    </section>
  <?php else: ?>
    <section class="eiser-page-banner">
      <div class="store-container eiser-page-banner-inner">
        <div>
          <h1>Catalogue des chaussures</h1>
          <p>Parcourez nos modèles disponibles et affinez votre recherche.</p>
        </div>
        <div class="eiser-breadcrumb">
          <a href="/produits">Boutique</a>
          <span>/</span>
          <span>Catalogue</span>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="eiser-section" id="catalogue">
    <div class="store-container">
      <?php if ($isLandingView): ?>
        <div class="eiser-section-heading">
          <h2>Nos produits</h2>
          <p>Explorez l’ensemble des chaussures disponibles en boutique</p>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>

      <div class="eiser-shop-layout">
        <aside class="eiser-sidebar" aria-label="Filtres de la boutique">
          <div class="eiser-widget">
            <h3 class="eiser-widget-title">Catégories</h3>
            <ul class="eiser-cat-list">
              <li>
                <a class="eiser-cat-link <?= $categoryId === null ? 'is-active' : '' ?>" href="<?= htmlspecialchars($categoryUrl(null), ENT_QUOTES, 'UTF-8') ?>">
                  <span>Toutes les catégories</span>
                  <span class="eiser-cat-dot"></span>
                </a>
              </li>
              <?php foreach ($categories as $category): ?>
                <?php $isActiveCat = $categoryId === (int) $category['id']; ?>
                <li>
                  <a class="eiser-cat-link <?= $isActiveCat ? 'is-active' : '' ?>" href="<?= htmlspecialchars($categoryUrl((int) $category['id']), ENT_QUOTES, 'UTF-8') ?>">
                    <span><?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="eiser-cat-dot"></span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <div class="eiser-widget">
            <h3 class="eiser-widget-title">Trier par</h3>
            <ul class="eiser-cat-list">
              <li>
                <a class="eiser-cat-link <?= $sort === 'nom' ? 'is-active' : '' ?>" href="<?= htmlspecialchars($sortUrl('nom'), ENT_QUOTES, 'UTF-8') ?>">
                  <span>Nom<?= $sort === 'nom' ? ($direction === 'asc' ? ' (A–Z)' : ' (Z–A)') : '' ?></span>
                  <span class="eiser-cat-dot"></span>
                </a>
              </li>
              <li>
                <a class="eiser-cat-link <?= $sort === 'categorie' ? 'is-active' : '' ?>" href="<?= htmlspecialchars($sortUrl('categorie'), ENT_QUOTES, 'UTF-8') ?>">
                  <span>Catégorie<?= $sort === 'categorie' ? ($direction === 'asc' ? ' ↑' : ' ↓') : '' ?></span>
                  <span class="eiser-cat-dot"></span>
                </a>
              </li>
              <li>
                <a class="eiser-cat-link <?= $sort === 'prix' ? 'is-active' : '' ?>" href="<?= htmlspecialchars($sortUrl('prix'), ENT_QUOTES, 'UTF-8') ?>">
                  <span>Prix<?= $sort === 'prix' ? ($direction === 'asc' ? ' croissant' : ' décroissant') : '' ?></span>
                  <span class="eiser-cat-dot"></span>
                </a>
              </li>
            </ul>
          </div>
        </aside>

        <div>
          <div class="eiser-toolbar">
            <form class="eiser-toolbar-form" method="get" action="/produits" data-filter-form>
              <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
              <input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
              <?php if (($_GET['view'] ?? '') === 'storefront'): ?>
                <input type="hidden" name="view" value="storefront">
              <?php endif; ?>
              <div>
                <label class="form-label" for="search">Rechercher un produit</label>
                <input
                  class="form-control"
                  id="search"
                  name="search"
                  type="search"
                  value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                  placeholder="Nom, description ou catégorie"
                  data-debounce-search
                >
              </div>
              <div>
                <label class="form-label" for="category">Catégorie</label>
                <select class="form-select" id="category" name="category" data-submit-on-change>
                  <option value="">Toutes les catégories</option>
                  <?php foreach ($categories as $category): ?>
                    <option
                      value="<?= (int) $category['id'] ?>"
                      <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
                    ><?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="eiser-toolbar-actions">
                <button class="eiser-btn eiser-btn-primary eiser-btn-sm" type="submit">Rechercher</button>
                <a class="eiser-btn eiser-btn-outline eiser-btn-sm" href="<?= ($_GET['view'] ?? '') === 'storefront' ? '/produits?view=storefront' : '/produits' ?>">Effacer</a>
              </div>
            </form>
          </div>

          <div class="eiser-results-meta">
            <span><strong class="kv-num"><?= count($produits) ?></strong> modèle(s) disponible(s)</span>
            <span>Tri : <strong><?= htmlspecialchars(ucfirst($sort), ENT_QUOTES, 'UTF-8') ?></strong> (<?= $direction === 'asc' ? 'croissant' : 'décroissant' ?>)</span>
          </div>

          <?php if (empty($produits)): ?>
            <div class="alert alert-info" role="status">Aucun produit ne correspond à ces critères.</div>
          <?php else: ?>
            <div class="eiser-product-grid">
              <?php foreach ($produits as $produit): ?>
                <?php
                  $detailHref = '/detailsProduits/' . (int) $produit['id']
                      . (($_GET['view'] ?? '') === 'storefront' ? '?view=storefront' : '');
                ?>
                <article class="eiser-product-card">
                  <div class="eiser-product-thumb">
                    <a href="<?= htmlspecialchars($detailHref, ENT_QUOTES, 'UTF-8') ?>">
                      <img
                        src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
                    </a>
                    <span class="eiser-product-cat-tag"><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></span>

                    <div class="eiser-product-overlay">
                      <a class="eiser-overlay-btn" href="<?= htmlspecialchars($detailHref, ENT_QUOTES, 'UTF-8') ?>">
                        <?= kv_icon('eye', 'kv-icon kv-icon-sm') ?>
                        <span>Détail</span>
                      </a>
                      <?php if (AuthController::can('orders.create')): ?>
                        <a class="eiser-overlay-btn" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">
                          <?= kv_icon('cart', 'kv-icon kv-icon-sm') ?>
                          <span>Commander</span>
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div class="eiser-product-body">
                    <a href="<?= htmlspecialchars($detailHref, ENT_QUOTES, 'UTF-8') ?>">
                      <h3 class="eiser-product-title"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h3>
                    </a>
                    <?php if (!empty($produit['description'])): ?>
                      <p class="eiser-product-desc"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                      <p class="eiser-product-desc">Chaussure sélectionnée KitroVarotra.</p>
                    <?php endif; ?>

                    <div class="eiser-product-foot">
                      <span class="eiser-product-price kv-num"><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</span>
                      <div style="display: flex; gap: 6px;">
                        <a class="eiser-btn eiser-btn-outline eiser-btn-sm" href="<?= htmlspecialchars($detailHref, ENT_QUOTES, 'UTF-8') ?>">Détail</a>
                        <?php if (AuthController::can('orders.create')): ?>
                          <a class="eiser-btn eiser-btn-primary eiser-btn-sm" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">Commander</a>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../partials/storefront_layout_end.php'; ?>
<?php endif; ?>

<script>
  (function () {
    const form = document.querySelector('[data-filter-form]');
    if (!form) return;
    const search = form.querySelector('[data-debounce-search]');
    let timeout;

    if (search) {
      search.addEventListener('input', function () {
        window.clearTimeout(timeout);
        timeout = window.setTimeout(function () {
          form.submit();
        }, 400);
      });
    }

    form.querySelectorAll('[data-submit-on-change]').forEach(function (filter) {
      filter.addEventListener('change', function () {
        window.clearTimeout(timeout);
        form.submit();
      });
    });
  }());
</script>
