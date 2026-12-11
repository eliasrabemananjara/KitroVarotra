<?php
$sortUrl = static function (string $column) use ($search, $categoryId, $sort, $direction): string {
    $parameters = [
        'search' => $search,
        'sort' => $column,
        'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc'
    ];
    if ($categoryId !== null) {
        $parameters['category'] = $categoryId;
    }

    return '?' . http_build_query($parameters);
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des produits</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
    <main class="container py-4">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2 mb-0">Nos produits</h1>
            <nav class="d-flex gap-2">
                <?php if (AuthController::can('products.create')): ?>
                    <a class="btn btn-primary" href="/ajoutProduit">Ajouter un produit</a>
                <?php endif; ?>
            </nav>
        </header>

        <?php include __DIR__ . '/../partials/navigation.php'; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if (!empty($erreur)): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="row g-3 align-items-end mb-4" method="get" action="/produits" data-filter-form>
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
            <div class="col-md-6">
                <label class="form-label" for="search">Rechercher un produit</label>
                <input
                    class="form-control"
                    id="search"
                    name="search"
                    type="search"
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Nom, description ou catégorie"
                    data-debounce-search
                >
            </div>
            <div class="col-md-3">
                <label class="form-label" for="category">Catégorie</label>
                <select class="form-select" id="category" name="category" data-submit-on-change>
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>
                        ><?= htmlspecialchars($category['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Rechercher</button>
                <a class="btn btn-outline-secondary" href="/produits">Effacer</a>
            </div>
        </form>

        <?php if (empty($produits)): ?>
            <div class="alert alert-info" role="status">Aucun produit ne correspond à ces critères.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle bg-white">
                    <thead>
                        <tr>
                            <th scope="col">Image</th>
                            <th scope="col" aria-sort="<?= $sort === 'nom' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                                <a href="<?= htmlspecialchars($sortUrl('nom'), ENT_QUOTES, 'UTF-8') ?>">Nom<?= $sort === 'nom' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
                            </th>
                            <th scope="col" aria-sort="<?= $sort === 'categorie' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                                <a href="<?= htmlspecialchars($sortUrl('categorie'), ENT_QUOTES, 'UTF-8') ?>">Catégorie<?= $sort === 'categorie' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
                            </th>
                            <th scope="col" aria-sort="<?= $sort === 'prix' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
                                <a href="<?= htmlspecialchars($sortUrl('prix'), ENT_QUOTES, 'UTF-8') ?>">Prix<?= $sort === 'prix' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
                            </th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td>
                                    <a href="/detailsProduits/<?= (int) $produit['id'] ?>">
                                        <img
                                            src="<?= htmlspecialchars('/assets/' . rawurlencode($produit['image']), ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>"
                                            width="80">
                                    </a>
                                </td>
                                <td><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= number_format((float) $produit['prix'], 2, ',', ' ') ?> Ar</td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-secondary" href="/detailsProduits/<?= (int) $produit['id'] ?>">Détail</a>
                                    <?php if (AuthController::can('orders.create')): ?>
                                        <a class="btn btn-sm btn-primary" href="/createCommande?idProduit=<?= (int) $produit['id'] ?>">Commander</a>
                                    <?php endif; ?>
                                    <?php if (AuthController::can('products.update')): ?>
                                        <a class="btn btn-sm btn-outline-primary" href="/modifierProduit/<?= (int) $produit['id'] ?>">Modifier</a>
                                    <?php endif; ?>
                                    <?php if (AuthController::can('products.delete')): ?>
                                        <form
                                            class="d-inline"
                                            method="post"
                                            action="/supprimerProduit/<?= (int) $produit['id'] ?>"
                                            data-prevent-double-submit
                                            onsubmit="return confirm('Mettre ce produit à la corbeille ?');">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Mettre à la corbeille</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
    <script>
        (function () {
            const form = document.querySelector('[data-filter-form]');
            const search = form.querySelector('[data-debounce-search]');
            let timeout;

            search.addEventListener('input', function () {
                window.clearTimeout(timeout);
                timeout = window.setTimeout(function () {
                    form.submit();
                }, 400);
            });

            form.querySelectorAll('[data-submit-on-change]').forEach(function (filter) {
                filter.addEventListener('change', function () {
                    window.clearTimeout(timeout);
                    form.submit();
                });
            });
        }());
    </script>
</body>
</html>
