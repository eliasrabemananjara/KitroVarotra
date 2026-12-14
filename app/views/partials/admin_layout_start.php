<?php
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? 'Administration';
$pageSubtitle = $pageSubtitle ?? '';
$activeNav = $activeNav ?? '';
$pageActionsHtml = $pageActionsHtml ?? '';
$includeValidationAjax = $includeValidationAjax ?? false;

$canHome = AuthController::can('home.view');
$canDashboard = AuthController::can('dashboard.view');
$canOrders = AuthController::can('orders.view');
$canClients = AuthController::can('clients.view');
$canCreateOrders = AuthController::can('orders.create');
$canCreateProducts = AuthController::can('products.create');
$canCreateUsers = AuthController::can('users.create');
$canTrash = AuthController::can('trash.view');

$currentUser = AuthController::currentUser();
$isLoggedIn = $currentUser !== null;
$accountName = $isLoggedIn
    ? trim($currentUser['prenom'] . ' ' . $currentUser['nom'])
    : 'Invité';
if ($accountName === '' && $isLoggedIn) {
    $accountName = $currentUser['email'];
}
$initials = 'KV';
if ($isLoggedIn) {
    $parts = preg_split('/\s+/', trim($accountName)) ?: [];
    $first = mb_substr($parts[0] ?? 'K', 0, 1, 'UTF-8');
    $second = mb_substr($parts[1] ?? ($currentUser['role'] ?? 'V'), 0, 1, 'UTF-8');
    $initials = mb_strtoupper($first . $second, 'UTF-8');
}

$cartCount = 0;
if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $qty) {
        $cartCount += max(0, (int) $qty);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — KitroVarotra Admin</title>
  <link rel="stylesheet" href="/css/tokens.css">
  <link rel="stylesheet" href="/css/admin.css">
  <script src="/js/admin-ui.js" defer></script>
  <script src="/js/prevent-double-submit.js" defer></script>
  <?php if ($includeValidationAjax): ?>
    <script src="/js/validation-ajax.js" defer></script>
  <?php endif; ?>
</head>
<body class="admin-body">
<div class="admin-shell">
  <div class="admin-backdrop" data-admin-backdrop></div>

  <aside class="admin-sidebar" data-admin-sidebar aria-label="Menu d'administration">
    <div class="admin-sidebar-brand">
      <a class="admin-brand-link" href="<?= $canDashboard ? '/dashboard' : ($canHome ? '/accueil' : '/produits') ?>">
        <span class="admin-brand-mark">
          <?= kv_icon('brand-shoe') ?>
        </span>
        <span class="admin-brand-text">
          <span class="admin-brand-name">KitroVarotra</span>
          <span class="admin-brand-sub">Administration</span>
        </span>
      </a>
      <button class="admin-sidebar-close" type="button" data-admin-sidebar-close aria-label="Fermer le menu">
        <?= kv_icon('x') ?>
      </button>
    </div>

    <nav class="admin-sidebar-nav" aria-label="Navigation back-office">
      <div>
        <div class="admin-nav-group-label">Pilotage</div>
        <ul class="admin-nav-list">
          <?php if ($canHome): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'accueil' ? 'is-active' : '' ?>" href="/accueil">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('home') ?>
                  <span>Accueil</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
          <?php if ($canDashboard): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'dashboard' ? 'is-active' : '' ?>" href="/dashboard">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('dashboard') ?>
                  <span>Tableau de bord</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>

      <div>
        <div class="admin-nav-group-label">Catalogue &amp; Ventes</div>
        <ul class="admin-nav-list">
          <?php if ($canOrders): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'commandes' ? 'is-active' : '' ?>" href="/listeCommande">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('orders') ?>
                  <span>Commandes</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
          <li>
            <a class="admin-nav-link <?= $activeNav === 'produits' ? 'is-active' : '' ?>" href="/produits">
              <span class="admin-nav-link-inner">
                <?= kv_icon('products') ?>
                <span>Produits</span>
              </span>
            </a>
          </li>
          <?php if ($canCreateProducts): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'ajoutProduit' ? 'is-active' : '' ?>" href="/ajoutProduit">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('plus') ?>
                  <span>Nouveau produit</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
          <?php if ($canCreateOrders): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'panier' ? 'is-active' : '' ?>" href="/panier">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('cart') ?>
                  <span>Panier</span>
                </span>
                <?php if ($cartCount > 0): ?>
                  <span class="admin-nav-count kv-num"><?= $cartCount ?></span>
                <?php endif; ?>
              </a>
            </li>
          <?php endif; ?>
          <?php if ($canClients): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'clients' ? 'is-active' : '' ?>" href="/clients">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('clients') ?>
                  <span>Clients</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>

      <div>
        <div class="admin-nav-group-label">Système</div>
        <ul class="admin-nav-list">
          <?php if ($canTrash): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'corbeille' ? 'is-active' : '' ?>" href="/corbeille">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('trash') ?>
                  <span>Corbeille</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
          <?php if ($canCreateUsers): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'register' ? 'is-active' : '' ?>" href="/register">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('user-plus') ?>
                  <span>Créer un compte</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
          <?php if ($isLoggedIn): ?>
            <li>
              <a class="admin-nav-link <?= $activeNav === 'profil' ? 'is-active' : '' ?>" href="/profil">
                <span class="admin-nav-link-inner">
                  <?= kv_icon('user') ?>
                  <span>Mon profil</span>
                </span>
              </a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </nav>

    <div class="admin-sidebar-footer">
      <a class="admin-storefront-shortcut" href="/produits?view=storefront">
        <?= kv_icon('store', 'kv-icon kv-icon-sm') ?>
        <span>Aperçu boutique visiteur</span>
      </a>
      <?php if ($isLoggedIn): ?>
        <div class="admin-user-box">
          <div class="admin-avatar"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></div>
          <div class="admin-user-meta">
            <div class="admin-user-name"><?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="admin-user-role"><?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?></div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </aside>

  <div class="admin-main-wrap">
    <header class="admin-topbar">
      <div class="admin-topbar-left">
        <button
          class="admin-menu-toggle"
          type="button"
          data-admin-menu-toggle
          aria-expanded="false"
          aria-label="Ouvrir le menu">
          <?= kv_icon('menu') ?>
        </button>
        <div class="admin-breadcrumb">
          <span>Administration</span>
          <span class="admin-breadcrumb-sep">/</span>
          <span class="admin-breadcrumb-current"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
      </div>

      <div class="admin-topbar-right">
        <a class="admin-topbar-pill" href="/produits?view=storefront" title="Voir l'interface visiteur">
          <?= kv_icon('store', 'kv-icon kv-icon-sm') ?>
          <span class="admin-topbar-pill-label">Boutique</span>
        </a>
        <?php if ($isLoggedIn): ?>
          <a class="admin-topbar-pill" href="/profil">
            <?= kv_icon('user', 'kv-icon kv-icon-sm') ?>
            <span class="admin-topbar-pill-label"><?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?></span>
          </a>
          <form method="post" action="/logout">
            <button class="admin-logout-btn" type="submit">
              <?= kv_icon('logout', 'kv-icon kv-icon-sm') ?>
              <span class="admin-topbar-pill-label">Déconnexion</span>
            </button>
          </form>
        <?php else: ?>
          <a class="admin-btn admin-btn-primary admin-btn-sm" href="/login">Connexion</a>
        <?php endif; ?>
      </div>
    </header>

    <main class="admin-content">
      <div class="admin-page-header">
        <div>
          <h1 class="admin-page-title"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>
          <?php if ($pageSubtitle !== ''): ?>
            <p class="admin-page-subtitle"><?= htmlspecialchars($pageSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
          <?php endif; ?>
        </div>
        <?php if ($pageActionsHtml !== ''): ?>
          <div class="admin-page-actions"><?= $pageActionsHtml ?></div>
        <?php endif; ?>
      </div>
