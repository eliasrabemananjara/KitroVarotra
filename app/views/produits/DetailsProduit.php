<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche produit</title>
</head>
<body>
    <main>
        <a href="/produits">Retour aux produits</a>
        <?php if ($produit === null): ?>
            <h1>Produit introuvable</h1>
        <?php else: ?>
            <article>
                <img
                    src="<?= htmlspecialchars($produit['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                    width="300">
                <h1><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Catégorie : <?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><?= htmlspecialchars($produit['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                <p>Prix : <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</p>
                <form action="">
                    <button type ="submit">Commander</button>
                </form>
            </article>
        <?php endif; ?>
    </main>
</body>
</html>