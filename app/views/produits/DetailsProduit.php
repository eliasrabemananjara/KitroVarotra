<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche produit</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
    <main class="container py-4">
        <?php include __DIR__ . '/../partials/navigation.php'; ?>

        <?php if ($produit === null): ?>
            <h1>Produit introuvable</h1>
        <?php else: ?>
            <article class="card">
                <div class="card-body">
                <img
                    src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                    width="300">
                <h1 class="h2 mt-3"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Catégorie : <?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= htmlspecialchars($produit['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <p>Prix : <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</p>
                <?php if (AuthController::can('products.update')): ?>
                    <a class="btn btn-outline-primary" href="/modifierProduit/<?= (int) $produit['id'] ?>">Modifier</a>
                <?php endif; ?>
                <?php if (AuthController::can('products.delete')): ?>
                    <form
                        class="d-inline"
                        method="post"
                        action="/supprimerProduit/<?= (int) $produit['id'] ?>"
                        data-prevent-double-submit
                        onsubmit="return confirm('Mettre ce produit à la corbeille ?');">
                        <button class="btn btn-outline-danger" type="submit">Mettre à la corbeille</button>
                    </form>
                <?php endif; ?>
                <?php if (AuthController::can('orders.create')): ?>
                    <a class="btn btn-primary" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">Commander</a>
                <?php endif; ?>
                </div>
            </article>
        <?php endif; ?>
    </main>
</body>
</html>