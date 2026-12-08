<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Produits</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Nos produits</h1>
    <nav class="d-flex gap-3">
      <a href="/panier">Voir le panier</a>
      <a href="/listeCommande">Commandes</a>
    </nav>
  </header>

  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (empty($produits)): ?>
    <div class="alert alert-info">Aucun produit n’est disponible pour le moment.</div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($produits as $produit): ?>
        <div class="col-sm-6 col-lg-4">
          <article class="card h-100">
            <?php if (!empty($produit['image'])): ?>
              <img
                src="<?= htmlspecialchars($produit['image'], ENT_QUOTES, 'UTF-8') ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                style="height: 220px; object-fit: cover;"
              >
            <?php endif; ?>
            <div class="card-body d-flex flex-column">
              <h2 class="h5 card-title"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
              <?php if (!empty($produit['description'])): ?>
                <p class="card-text"><?= htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8') ?></p>
              <?php endif; ?>
              <p class="fw-bold mt-auto">
                <?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar
              </p>
              <a
                class="btn btn-outline-secondary mb-2"
                href="/detailsProduits/<?= (int) $produit['id'] ?>"
              >Voir le détail</a>
              <a
                class="btn btn-primary"
                href="/createCommande?idProduit=<?= (int) $produit['id'] ?>"
              >Commander</a>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
