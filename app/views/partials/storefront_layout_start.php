<?php
require_once __DIR__ . '/icons.php';

$pageTitle = $pageTitle ?? 'Boutique';
$activeStoreNav = $activeStoreNav ?? 'produits';

$canHome = AuthController::can('home.view');
$canDashboard = AuthController::can('dashboard.view');
$canOrders = AuthController::can('orders.view');
$canClients = AuthController::can('clients.view');
$canCreateOrders = AuthController::can('orders.create');

$currentUser = AuthController::currentUser();
$isLoggedIn = $currentUser !== null;
$accountName = $isLoggedIn
    ? trim($currentUser['prenom'] . ' ' . $currentUser['nom'])
    : '';
if ($accountName === '' && $isLoggedIn) {
    $accountName = $currentUser['email'];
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
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — KitroVarotra</title>
  <link rel="stylesheet" href="/css/tokens.css">
  <link rel="stylesheet" href="/css/storefront.css">
  <script src="/js/storefront-ui.js" defer></script>
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="store-body">

<div class="eiser-top-bar">
  <div class="store-container eiser-top-bar-inner">
    <div class="eiser-top-list">
      <span>Boutique de chaussures KitroVarotra</span>
      <span class="eiser-top-sep">|</span>
      <span>Tarifs en Ariary (Ar)</span>
    </div>
    <div class="eiser-top-list">
      <?php if ($isLoggedIn): ?>
        <span>Connecté : <?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?>)</span>
        <?php if ($canDashboard): ?>
          <span class="eiser-top-sep">|</span>
          <a href="/dashboard">Retour au back-office</a>
        <?php elseif ($canHome): ?>
          <span class="eiser-top-sep">|</span>
          <a href="/accueil">Espace gestion</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="/login">Espace personnel / Connexion</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<header class="eiser-navbar" data-eiser-navbar>
  <div class="store-container eiser-navbar-inner">
    <a class="eiser-brand" href="/produits">
      <span class="eiser-brand-badge">
        <?= kv_icon('brand-shoe') ?>
      </span>
      <span class="eiser-brand-wordmark">Kitro<span>Varotra</span></span>
    </a>

    <nav aria-label="Navigation boutique">
      <ul class="eiser-nav-links">
        <li>
          <a class="eiser-nav-link <?= $activeStoreNav === 'produits' ? 'is-active' : '' ?>" href="/produits">Boutique</a>
        </li>
        <?php if ($canHome): ?>
          <li>
            <a class="eiser-nav-link" href="/accueil">Accueil</a>
          </li>
        <?php endif; ?>
        <?php if ($canOrders): ?>
          <li>
            <a class="eiser-nav-link" href="/listeCommande">Commandes</a>
          </li>
        <?php endif; ?>
        <?php if ($canClients): ?>
          <li>
            <a class="eiser-nav-link" href="/clients">Clients</a>
          </li>
        <?php endif; ?>
        <?php if ($canDashboard): ?>
          <li>
            <a class="eiser-nav-link" href="/dashboard">Administration</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>

    <div class="eiser-nav-actions">
      <?php if ($canCreateOrders): ?>
        <a class="eiser-icon-btn <?= $activeStoreNav === 'panier' ? 'is-active' : '' ?>" href="/panier" aria-label="Voir le panier">
          <?= kv_icon('cart') ?>
          <span class="eiser-icon-btn-label">Panier</span>
          <?php if ($cartCount > 0): ?>
            <span class="eiser-cart-count kv-num"><?= $cartCount ?></span>
          <?php endif; ?>
        </a>
      <?php endif; ?>

      <?php if ($isLoggedIn): ?>
        <a class="eiser-icon-btn" href="/profil" aria-label="Mon profil">
          <?= kv_icon('user') ?>
          <span class="eiser-icon-btn-label">Profil</span>
        </a>
        <form method="post" action="/logout">
          <button class="eiser-icon-btn" type="submit" aria-label="Déconnexion">
            <?= kv_icon('logout') ?>
            <span class="eiser-icon-btn-label">Déconnexion</span>
          </button>
        </form>
      <?php else: ?>
        <a class="eiser-btn eiser-btn-primary eiser-btn-sm" href="/login">
          <?= kv_icon('login', 'kv-icon kv-icon-sm') ?>
          <span>Connexion</span>
        </a>
      <?php endif; ?>

      <button
        class="eiser-mobile-toggle"
        type="button"
        data-eiser-mobile-toggle
        aria-expanded="false"
        aria-label="Menu">
        <?= kv_icon('menu') ?>
      </button>
    </div>
  </div>

  <div class="eiser-mobile-drawer" data-eiser-mobile-drawer>
    <ul class="eiser-mobile-links">
      <li><a class="<?= $activeStoreNav === 'produits' ? 'is-active' : '' ?>" href="/produits">Boutique</a></li>
      <?php if ($canHome): ?>
        <li><a href="/accueil">Accueil</a></li>
      <?php endif; ?>
      <?php if ($canOrders): ?>
        <li><a href="/listeCommande">Commandes</a></li>
      <?php endif; ?>
      <?php if ($canClients): ?>
        <li><a href="/clients">Clients</a></li>
      <?php endif; ?>
      <?php if ($canCreateOrders): ?>
        <li><a class="<?= $activeStoreNav === 'panier' ? 'is-active' : '' ?>" href="/panier">Panier (<?= $cartCount ?>)</a></li>
      <?php endif; ?>
      <?php if ($canDashboard): ?>
        <li><a href="/dashboard">Administration</a></li>
      <?php endif; ?>
    </ul>
  </div>
</header>

<main class="eiser-main">
