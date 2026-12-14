<?php
require_once __DIR__ . '/partials/icons.php';

$pageTitle = 'Bienvenue sur KitroVarotra';
$pageSubtitle = 'Choisissez une rubrique pour accéder à votre espace de gestion.';
$activeNav = 'accueil';

include __DIR__ . '/partials/admin_layout_start.php';
?>

<div class="admin-grid-3">
  <?php if (AuthController::can('dashboard.view')): ?>
    <section class="admin-hub-card">
      <div class="admin-hub-icon"><?= kv_icon('dashboard') ?></div>
      <h2 class="admin-hub-title">Tableau de bord</h2>
      <p class="admin-hub-desc">Suivre le chiffre d'affaires, les commandes validées et les indicateurs du jour.</p>
      <a class="admin-btn admin-btn-primary" href="/dashboard">Ouvrir le tableau de bord</a>
    </section>
  <?php endif; ?>

  <section class="admin-hub-card">
    <div class="admin-hub-icon"><?= kv_icon('products') ?></div>
    <h2 class="admin-hub-title">Produits</h2>
    <p class="admin-hub-desc">Consulter et gérer le catalogue des chaussures disponibles.</p>
    <a class="admin-btn admin-btn-primary" href="/produits">Voir les produits</a>
  </section>

  <?php if (AuthController::can('orders.view')): ?>
    <section class="admin-hub-card">
      <div class="admin-hub-icon"><?= kv_icon('orders') ?></div>
      <h2 class="admin-hub-title">Commandes</h2>
      <p class="admin-hub-desc">Consulter, filtrer et traiter les commandes enregistrées.</p>
      <a class="admin-btn admin-btn-primary" href="/listeCommande">Voir les commandes</a>
    </section>
  <?php endif; ?>

  <?php if (AuthController::can('orders.create')): ?>
    <section class="admin-hub-card">
      <div class="admin-hub-icon"><?= kv_icon('cart') ?></div>
      <h2 class="admin-hub-title">Panier</h2>
      <p class="admin-hub-desc">Accéder au panier en cours et confirmer une nouvelle commande.</p>
      <a class="admin-btn admin-btn-outline" href="/panier">Voir le panier</a>
    </section>
  <?php endif; ?>

  <?php if (AuthController::can('clients.view')): ?>
    <section class="admin-hub-card">
      <div class="admin-hub-icon"><?= kv_icon('clients') ?></div>
      <h2 class="admin-hub-title">Clients</h2>
      <p class="admin-hub-desc">Consulter et mettre à jour les fiches des clients.</p>
      <a class="admin-btn admin-btn-outline" href="/clients">Voir les clients</a>
    </section>
  <?php endif; ?>

  <?php if (AuthController::can('trash.view')): ?>
    <section class="admin-hub-card">
      <div class="admin-hub-icon"><?= kv_icon('trash') ?></div>
      <h2 class="admin-hub-title">Corbeille</h2>
      <p class="admin-hub-desc">Restaurer ou supprimer définitivement des éléments archivés.</p>
      <a class="admin-btn admin-btn-outline" href="/corbeille">Ouvrir la corbeille</a>
    </section>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/partials/admin_layout_end.php'; ?>
