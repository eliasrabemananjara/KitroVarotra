<?php
require_once __DIR__ . '/../partials/icons.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accès refusé — KitroVarotra</title>
  <link rel="stylesheet" href="/css/tokens.css">
  <link rel="stylesheet" href="/css/auth.css">
</head>
<body class="auth-body">
<main class="auth-error-card">
  <div style="width: 54px; height: 54px; margin: 0 auto 16px; border-radius: 50%; background: var(--kv-danger-bg); color: var(--kv-danger); display: grid; place-items: center;">
    <?= kv_icon('lock', 'kv-icon kv-icon-lg') ?>
  </div>
  <h1 style="font-family: var(--kv-font-display); font-size: 24px; margin: 0 0 8px; color: var(--kv-ink);">403 — Accès refusé</h1>
  <p style="color: var(--kv-ink-muted); margin: 0 0 24px;">
    Votre rôle ne vous autorise pas à accéder à cette page ou à effectuer cette action.
  </p>
  <a class="auth-btn auth-btn-primary" href="/produits" style="max-width: 240px; margin: 0 auto;">Retour aux produits</a>
</main>
</body>
</html>
