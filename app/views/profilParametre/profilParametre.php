<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon profil</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="mb-4">
    <h1 class="h2 mb-0">Mon profil</h1>
  </header>

  <?php include __DIR__ . '/../partials/navigation.php'; ?>

  <?php if ($success): ?>
    <div class="alert alert-success" role="status">Votre profil a été mis à jour.</div>
  <?php endif; ?>

  <section class="card">
    <div class="card-body">
      <h2 class="h5 mb-4">Informations personnelles</h2>
      <form method="post" action="/profil">
        <div class="mb-3">
          <label class="form-label" for="nom">Nom</label>
          <input
            class="form-control <?= $errors['nom'] !== '' ? 'is-invalid' : '' ?>"
            id="nom"
            name="nom"
            type="text"
            minlength="2"
            maxlength="100"
            value="<?= htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8') ?>"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($errors['nom'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="email">Adresse e-mail</label>
          <input
            class="form-control <?= $errors['email'] !== '' ? 'is-invalid' : '' ?>"
            id="email"
            name="email"
            type="email"
            maxlength="100"
            value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="email"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <button class="btn btn-primary" type="submit">Enregistrer les modifications</button>
      </form>
    </div>
  </section>
</main>
</body>
</html>