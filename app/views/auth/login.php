<?php
require_once __DIR__ . '/../partials/icons.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — KitroVarotra</title>
  <link rel="stylesheet" href="/css/tokens.css">
  <link rel="stylesheet" href="/css/auth.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="auth-body">
<main class="auth-shell">
  <section class="auth-showcase">
    <div>
      <div class="auth-brand" style="margin-bottom: 24px;">
        <span class="auth-brand-mark"><?= kv_icon('brand-shoe') ?></span>
        <span class="auth-brand-name">Kitro<span>Varotra</span></span>
      </div>
      <h1 class="auth-showcase-title">Boutique &amp; Gestion de chaussures</h1>
      <p class="auth-showcase-desc">
        Accédez à l’espace de gestion back-office ou parcourez directement le catalogue public en tant que visiteur.
      </p>
    </div>

    <div class="auth-showcase-img">
      <img src="/assets/Mocassin%20cuir.jpeg" alt="KitroVarotra — Chaussures">
    </div>
  </section>

  <section class="auth-panel">
    <h2 class="auth-panel-title">Connexion</h2>
    <p class="auth-panel-sub">Renseignez vos identifiants pour ouvrir votre session.</p>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="/login" data-prevent-double-submit>
      <div class="auth-field">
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

      <div class="auth-field">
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

      <button class="auth-btn auth-btn-primary" type="submit">
        <?= kv_icon('login', 'kv-icon kv-icon-sm') ?>
        <span>Se connecter</span>
      </button>
    </form>

    <div class="auth-divider">ou</div>

    <a class="auth-btn auth-btn-store" href="/produits">
      <?= kv_icon('store', 'kv-icon kv-icon-sm') ?>
      <span>Voir en tant que visiteur</span>
    </a>

    <?php if (AuthController::can('users.create')): ?>
      <p class="auth-footer-link">
        <a href="/register">Créer un compte utilisateur</a>
      </p>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
