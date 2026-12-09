<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Corbeille</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Corbeille</h1>
    <nav class="d-flex gap-2">
      <a class="btn btn-outline-secondary" href="/accueil">Accueil</a>
      <a class="btn btn-outline-secondary" href="/produits">Produits</a>
      <a class="btn btn-outline-secondary" href="/listeCommande">Commandes</a>
      <a class="btn btn-outline-secondary" href="/clients">Clients</a>
    </nav>
  </header>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <p class="text-muted">
    La suppression définitive d’une commande supprime aussi ses lignes.
    Un produit ou un client lié à une commande ne peut être supprimé définitivement.
  </p>

  <section class="mb-5">
    <h2 class="h4">Produits</h2>
    <?php if (empty($produits)): ?>
      <p class="text-muted">Aucun produit dans la corbeille.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
          <thead>
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Catégorie</th>
              <th scope="col">Prix</th>
              <th scope="col">Supprimé le</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($produits as $produit): ?>
              <tr>
                <td><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar</td>
                <td><?= htmlspecialchars($produit['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-nowrap">
                  <form class="d-inline" method="post" action="/corbeille/produits/<?= (int) $produit['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/produits/<?= (int) $produit['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                    <button class="btn btn-sm btn-danger" type="submit">Supprimer définitivement</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <section class="mb-5">
    <h2 class="h4">Commandes</h2>
    <?php if (empty($commandes)): ?>
      <p class="text-muted">Aucune commande dans la corbeille.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
          <thead>
            <tr>
              <th scope="col">N°</th>
              <th scope="col">Date</th>
              <th scope="col">Client</th>
              <th scope="col">Statut</th>
              <th scope="col">Total</th>
              <th scope="col">Supprimé le</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($commandes as $commande): ?>
              <tr>
                <td><?= (int) $commande['id'] ?></td>
                <td><?= htmlspecialchars($commande['dateCommande'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($commande['nomClient'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</td>
                <td><?= htmlspecialchars($commande['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-nowrap">
                  <form class="d-inline" method="post" action="/corbeille/commandes/<?= (int) $commande['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/commandes/<?= (int) $commande['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement cette commande et ses lignes ?');">
                    <button class="btn btn-sm btn-danger" type="submit">Supprimer définitivement</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <section class="mb-5">
    <h2 class="h4">Clients</h2>
    <?php if (empty($clients)): ?>
      <p class="text-muted">Aucun client dans la corbeille.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
          <thead>
            <tr>
              <th scope="col">Nom</th>
              <th scope="col">Contact</th>
              <th scope="col">Commandes liées</th>
              <th scope="col">Supprimé le</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($clients as $client): ?>
              <tr>
                <td><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($client['contact'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= (int) $client['nombreCommandes'] ?></td>
                <td><?= htmlspecialchars($client['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
                <td class="text-nowrap">
                  <form class="d-inline" method="post" action="/corbeille/clients/<?= (int) $client['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="btn btn-sm btn-outline-primary" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/clients/<?= (int) $client['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement ce client ?');">
                    <button class="btn btn-sm btn-danger" type="submit">Supprimer définitivement</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
