<?php
$isLoggedIn = isset($_SESSION['user'])
    && is_array($_SESSION['user'])
    && !empty($_SESSION['user']['id']);
?>
<nav class="d-flex flex-wrap align-items-center gap-2 mb-4" aria-label="Navigation principale">
  <a class="btn btn-outline-secondary" href="/accueil">Accueil</a>
  <a class="btn btn-outline-secondary" href="/produits">Produits</a>
  <a class="btn btn-outline-secondary" href="/listeCommande">Commandes</a>
  <a class="btn btn-outline-secondary" href="/panier">Panier</a>

  <?php if ($isLoggedIn): ?>
    <a class="btn btn-outline-secondary" href="/clients">Clients</a>
    <a class="btn btn-outline-secondary" href="/corbeille">Corbeille</a>
    <form class="ms-auto" method="post" action="/logout">
      <button class="btn btn-outline-danger" type="submit">Déconnexion</button>
    </form>
  <?php else: ?>
    <a class="btn btn-primary ms-auto" href="/login">Connexion</a>
  <?php endif; ?>
</nav>
