<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
</head>
<body>
    <main>
        <form action="/ajoutProduit">
            <button type="submit">Ajout produit</button>
        </form>
        <h1>Nos produits</h1>
        <?php if (!empty($success)): ?>
            <p role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if (!empty($erreur)): ?>
            <p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <?php if (empty($produits)): ?>
            <p>Aucun produit disponible.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($produits as $produit): ?>
                    <li>
                        <article>
                            <a href="/detailsProduits/<?= (int) $produit['id'] ?>">
                                <img
                                    src="<?= htmlspecialchars($produit['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                    width="120">
                            </a>
                            <h2><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p>Categorie : <?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p>Prix : <?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</p>
                            <a href="/detailsProduits/<?= (int) $produit['id'] ?>">Voir le détail</a>
                            <a href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">Commander</a>
                            <a href="/modifierProduit/<?= (int) $produit['id'] ?>">Modifier</a>
                            <form
                                method="post"
                                action="/supprimerProduit/<?= (int) $produit['id'] ?>"
                                onsubmit="return confirm('Supprimer ce produit ?');">
                                <button type="submit">Supprimer</button>
                            </form>
                        </article>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </main>
</body>
</html>