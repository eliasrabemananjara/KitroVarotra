<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
    <main class="container py-4">
        <h1><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h1>
        <?php include __DIR__ . '/../partials/navigation.php'; ?>

        <?php if (empty($categories)): ?>
            <p>Aucune categorie n'est disponible. Ajoutez une categorie avant de creer un produit.</p>
        <?php else: ?>
            <form method="post" enctype="multipart/form-data" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" data-prevent-double-submit>
                <div>
                    <label for="idCategorie">Categorie</label>
                    <select
                        id="idCategorie"
                        name="idCategorie"
                        class="form-select <?= !empty($errors['idCategorie']) ? 'is-invalid' : '' ?>"
                        required>
                        <option value="">Choisir une categorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option
                                value="<?= (int) $categorie['id'] ?>"
                                <?= (string) $values['idCategorie'] === (string) $categorie['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['idCategorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                </div>

                <div>
                    <label for="nom">Nom du produit</label>
                    <input
                        id="nom"
                        name="nom"
                        type="text"
                        class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>"
                        maxlength="100"
                        value="<?= htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                </div>

                <div>
                    <label for="image">Image du produit</label>
                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="form-control <?= !empty($errors['image']) ? 'is-invalid' : '' ?>"
                        <?= $imageRequired ? 'required' : '' ?>>
                    <?php if (!empty($values['image'])): ?>
                        <input
                            type="hidden"
                            name="currentImage"
                            value="<?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>">
                        <p class="form-text">
                            Image actuelle : <?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    <?php endif; ?>
                    <div class="form-text">Formats JPEG, PNG ou WebP; taille maximale : 5 Mo.</div>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['image'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                </div>

                <div>
                    <label for="prix">Prix (Ar)</label>
                    <input
                        id="prix"
                        name="prix"
                        type="number"
                        class="form-control <?= !empty($errors['prix']) ? 'is-invalid' : '' ?>"
                        min="0.01"
                        max="99999999.99"
                        step="0.01"
                        value="<?= htmlspecialchars($values['prix'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['prix'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                </div>

                <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button class="btn btn-primary" type="submit"><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        <?php endif; ?>

    </main>
</body>
</html>