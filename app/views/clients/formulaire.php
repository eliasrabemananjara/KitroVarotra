<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <h1 class="h2"><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h1>
  <?php include __DIR__ . '/../partials/navigation.php'; ?>

  <p class="text-muted">Les coordonnées du client sont aussi affichées sur ses commandes liées.</p>

  <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" data-prevent-double-submit>
    <div class="mb-3">
      <label class="form-label" for="nom">Nom</label>
      <input
        class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>"
        id="nom"
        name="nom"
        type="text"
        minlength="2"
        maxlength="100"
        value="<?= htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8') ?>"
        required
      >
      <div class="invalid-feedback"><?= htmlspecialchars($errors['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
    </div>

    <div class="mb-3">
      <label class="form-label" for="contact">Contact</label>
      <input
        class="form-control <?= !empty($errors['contact']) ? 'is-invalid' : '' ?>"
        id="contact"
        name="contact"
        type="text"
        maxlength="100"
        value="<?= htmlspecialchars($values['contact'], ENT_QUOTES, 'UTF-8') ?>"
        required
      >
      <div class="invalid-feedback"><?= htmlspecialchars($errors['contact'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
    </div>

    <button class="btn btn-primary" type="submit"><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
    <a class="btn btn-outline-secondary" href="/clients">Annuler</a>
  </form>
</main>
</body>
</html>
