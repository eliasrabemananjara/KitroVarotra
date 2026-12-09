<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ajouter au panier</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <p><a class="btn btn-outline-secondary mb-3" href="/produits">Retour aux produits</a></p>
  <div class="card mx-auto" style="max-width: 640px;">
    <div class="card-body">
      <h1 class="h3"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
      <?php if (!empty($produit['description'])): ?>
        <p><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
      <p class="fw-bold"><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar</p>

      <form method="post" action="/panier/ajouter" data-prevent-double-submit>
        <input type="hidden" name="idProduit" value="<?= (int) $produit['id'] ?>">
        <div class="mb-3">
          <label class="form-label" for="quantite">Quantité</label>
          <input
            class="form-control <?= !empty($erreurQuantite) ? 'is-invalid' : '' ?>"
            id="quantite"
            name="quantite"
            type="number"
            min="1"
            step="1"
            value="<?= htmlspecialchars($quantite ?? '1', ENT_QUOTES, 'UTF-8') ?>"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($erreurQuantite ?? '', ENT_QUOTES, 'UTF-8') ?></div>
        </div>
        <button class="btn btn-primary" type="submit">Ajouter au panier</button>
        <a class="btn btn-outline-secondary" href="/panier">Voir le panier</a>
      </form>
    </div>
  </div>
</main>
</body>
</html>
