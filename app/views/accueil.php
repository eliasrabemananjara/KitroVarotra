<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-5">
  <header class="mb-4">
    <h1 class="h2">Bienvenue sur KitroVarotra</h1>
    <p class="text-muted">Choisissez une rubrique pour continuer.</p>
  </header>

  <?php include __DIR__ . '/partials/navigation.php'; ?>

  <div class="row g-4">
    <div class="col-md-4">
      <section class="card h-100">
        <div class="card-body d-flex flex-column">
          <h2 class="h5 card-title">Produits</h2>
          <p class="card-text">Consulter et gérer les produits disponibles.</p>
          <a class="btn btn-primary mt-auto" href="/produits">Voir les produits</a>
        </div>
      </section>
    </div>
    <?php if (AuthController::can('orders.view')): ?>
      <div class="col-md-4">
        <section class="card h-100">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 card-title">Commandes</h2>
            <p class="card-text">Consulter les commandes enregistrées.</p>
            <a class="btn btn-primary mt-auto" href="/listeCommande">Voir les commandes</a>
          </div>
        </section>
      </div>
    <?php endif; ?>
    <?php if (AuthController::can('orders.create')): ?>
      <div class="col-md-4">
        <section class="card h-100">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 card-title">Panier</h2>
            <p class="card-text">Accéder au panier et confirmer une commande.</p>
            <a class="btn btn-outline-primary mt-auto" href="/panier">Voir le panier</a>
          </div>
        </section>
      </div>
    <?php endif; ?>
    <?php if (AuthController::can('clients.view')): ?>
      <div class="col-md-4">
        <section class="card h-100">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 card-title">Clients</h2>
            <p class="card-text">Consulter et gérer les fiches des clients.</p>
            <a class="btn btn-outline-primary mt-auto" href="/clients">Voir les clients</a>
          </div>
        </section>
      </div>
    <?php endif; ?>
    <?php if (AuthController::can('trash.view')): ?>
      <div class="col-md-4">
        <section class="card h-100">
          <div class="card-body d-flex flex-column">
            <h2 class="h5 card-title">Corbeille</h2>
            <p class="card-text">Restaurer ou supprimer définitivement des éléments.</p>
            <a class="btn btn-outline-secondary mt-auto" href="/corbeille">Ouvrir la corbeille</a>
          </div>
        </section>
      </div>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
