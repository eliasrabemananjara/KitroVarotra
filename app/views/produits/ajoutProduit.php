<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <main class="container py-4">
        <h1><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h1>

        <?php if ($error !== ''): ?>
            <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if (empty($categories)): ?>
            <p>Aucune categorie n'est disponible. Ajoutez une categorie avant de creer un produit.</p>
        <?php else: ?>
            <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>">
                <div>
                    <label for="idCategorie">Categorie</label>
                    <select id="idCategorie" name="idCategorie" required>
                        <option value="">Choisir une categorie</option>
                        <?php foreach ($categories as $categorie): ?>
                            <option
                                value="<?= (int) $categorie['id'] ?>"
                                <?= (string) $values['idCategorie'] === (string) $categorie['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="nom">Nom du produit</label>
                    <input
                        id="nom"
                        name="nom"
                        type="text"
                        maxlength="100"
                        value="<?= htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div>
                    <label for="image">URL ou chemin de l'image</label>
                    <input
                        id="image"
                        name="image"
                        type="text"
                        maxlength="255"
                        value="<?= htmlspecialchars($values['image'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div>
                    <label for="prix">Prix (Ar)</label>
                    <input
                        id="prix"
                        name="prix"
                        type="number"
                        min="0.01"
                        max="99999999.99"
                        step="0.01"
                        value="<?= htmlspecialchars($values['prix'], ENT_QUOTES, 'UTF-8') ?>"
                        required>
                </div>

                <div>
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($values['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <button class="btn btn-primary" type="submit"><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
            </form>
        <?php endif; ?>

        <p><a class="btn btn-outline-secondary" href="/produits">Retour à la liste des produits</a></p>
    </main>
</body>
</html>