<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card">
        <div class="card-header text-center">
          <h1 class="h4 mb-0">Connexion</h1>
        </div>
        <div class="card-body">
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>

          <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>

          <form method="post" action="/login" data-prevent-double-submit>
            <div class="mb-3">
              <label for="email" class="form-label">Adresse e-mail</label>
              <input
                id="email"
                name="email"
                type="email"
                class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                maxlength="100"
                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="email"
                required
              >
              <div class="invalid-feedback"><?= htmlspecialchars($errors['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input
                id="password"
                name="password"
                type="password"
                class="form-control <?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                autocomplete="current-password"
                required
              >
              <div class="invalid-feedback"><?= htmlspecialchars($errors['password'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
          </form>

          <div class="d-grid mt-3">
            <a class="btn btn-outline-secondary" href="/produits">Voir en tant que visiteur</a>
          </div>
          <?php if (AuthController::can('users.create')): ?>
            <p class="text-center mt-2 mb-0">
              <a href="/register">Créer un compte utilisateur</a>
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>
</body>
</html>
