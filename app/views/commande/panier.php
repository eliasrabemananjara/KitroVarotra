<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panier</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Votre panier</h1>
    <a class="btn btn-outline-secondary" href="/produits">Ajouter d’autres produits</a>
  </header>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (empty($items)): ?>
    <div class="alert alert-info">Votre panier est vide.</div>
  <?php else: ?>
    <div class="table-responsive mb-4">
      <table class="table table-bordered align-middle bg-white">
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
              <td><?= htmlspecialchars($item['nom'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= number_format($item['prix'], 0, ',', ' ') ?> Ar</td>
              <td><?= (int) $item['quantite'] ?></td>
              <td><?= number_format($item['sousTotal'], 0, ',', ' ') ?> Ar</td>
              <td>
                <form method="post" action="/panier/supprimer" data-prevent-double-submit>
                  <input type="hidden" name="idProduit" value="<?= (int) $item['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit">Retirer</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3">Total</th>
            <th colspan="2"><?= number_format($total, 0, ',', ' ') ?> Ar</th>
          </tr>
        </tfoot>
      </table>
    </div>

    <?php if ($canConfirm): ?>
      <section class="card">
        <div class="card-body">
          <h2 class="h4">Informations du client</h2>
          <form method="post" action="/commande/confirmer" data-prevent-double-submit>
            <div class="mb-3">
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
            <div class="mb-3">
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
            <button class="btn btn-success" type="submit">Confirmer la commande</button>
          </form>
        </div>
      </section>
    <?php endif; ?>
  <?php endif; ?>
</main>
</body>
</html>
