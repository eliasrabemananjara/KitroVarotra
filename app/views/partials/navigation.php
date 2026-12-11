<?php
$canHome = AuthController::can('home.view');
$canDashboard = AuthController::can('dashboard.view');
$canOrders = AuthController::can('orders.view');
$canClients = AuthController::can('clients.view');
$canCreateOrders = AuthController::can('orders.create');
$canCreateUsers = AuthController::can('users.create');
$canTrash = AuthController::can('trash.view');
$currentUser = AuthController::currentUser();
$isLoggedIn = $currentUser !== null;
$accountName = $isLoggedIn
  ? trim($currentUser['prenom'] . ' ' . $currentUser['nom'])
  : '';
if ($accountName === '' && $isLoggedIn) {
  $accountName = $currentUser['email'];
}
?>
<nav class="d-flex flex-wrap align-items-center gap-2 mb-4" aria-label="Navigation principale">
  <a class="btn btn-outline-secondary" href="/produits">Produits</a>

  <?php if ($canHome): ?>
    <a class="btn btn-outline-secondary" href="/accueil">Accueil</a>
  <?php endif; ?>
  <?php if ($canDashboard): ?>
    <a class="btn btn-outline-secondary" href="/dashboard">Tableau de bord</a>
  <?php endif; ?>
  <?php if ($canOrders): ?>
    <a class="btn btn-outline-secondary" href="/listeCommande">Commandes</a>
  <?php endif; ?>
  <?php if ($canClients): ?>
    <a class="btn btn-outline-secondary" href="/clients">Clients</a>
  <?php endif; ?>
  <?php if ($canCreateOrders): ?>
    <a class="btn btn-outline-secondary" href="/panier">Panier</a>
  <?php endif; ?>
  <?php if ($canTrash): ?>
    <a class="btn btn-outline-secondary" href="/corbeille">Corbeille</a>
  <?php endif; ?>
  <?php if ($canCreateUsers): ?>
    <a class="btn btn-outline-secondary" href="/register">Créer un compte</a>
  <?php endif; ?>

  <?php if ($isLoggedIn): ?>
    <div class="ms-auto d-flex flex-wrap align-items-center gap-2">
      <span class="small text-muted">
        Connecté : <?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?>
      </span>
      <span class="badge bg-secondary">
        <?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?>
      </span>
      <a class="btn btn-outline-primary" href="/profil">Mon profil</a>
      <form method="post" action="/logout">
        <button class="btn btn-outline-danger" type="submit">Déconnexion</button>
      </form>
    </div>
  <?php else: ?>
    <a class="btn btn-primary ms-auto" href="/login">Connexion</a>
  <?php endif; ?>
</nav>
