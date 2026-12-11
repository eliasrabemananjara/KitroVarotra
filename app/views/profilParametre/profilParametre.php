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
  <?php if ($passwordSuccess): ?>
    <div class="alert alert-success" role="status">Votre mot de passe a été modifié.</div>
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

  <section class="card mt-4">
    <div class="card-body">
      <h2 class="h5 mb-4">Changer le mot de passe</h2>
      <form method="post" action="/profil/mot-de-passe">
        <div class="mb-3">
          <label class="form-label" for="ancien_mot_de_passe">Ancien mot de passe</label>
          <input
            class="form-control <?= $passwordErrors['ancien'] !== '' ? 'is-invalid' : '' ?>"
            id="ancien_mot_de_passe"
            name="ancien_mot_de_passe"
            type="password"
            autocomplete="current-password"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($passwordErrors['ancien'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="nouveau_mot_de_passe">Nouveau mot de passe</label>
          <input
            class="form-control <?= $passwordErrors['nouveau'] !== '' ? 'is-invalid' : '' ?>"
            id="nouveau_mot_de_passe"
            name="nouveau_mot_de_passe"
            type="password"
            minlength="8"
            autocomplete="new-password"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($passwordErrors['nouveau'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <div class="mb-3">
          <label class="form-label" for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
          <input
            class="form-control <?= $passwordErrors['confirmation'] !== '' ? 'is-invalid' : '' ?>"
            id="confirmation_mot_de_passe"
            name="confirmation_mot_de_passe"
            type="password"
            minlength="8"
            autocomplete="new-password"
            required
          >
          <div class="invalid-feedback"><?= htmlspecialchars($passwordErrors['confirmation'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>

        <button class="btn btn-primary" type="submit">Modifier le mot de passe</button>
      </form>
    </div>
  </section>
</main>
</body>
</html>