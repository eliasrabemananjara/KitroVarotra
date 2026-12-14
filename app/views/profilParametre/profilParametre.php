<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = 'Mon profil';
$pageSubtitle = 'Gérez vos informations personnelles et la sécurité de votre compte.';
$activeNav = 'profil';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<?php if ($success): ?>
  <div class="alert alert-success" role="status">Votre profil a été mis à jour.</div>
<?php endif; ?>
<?php if ($passwordSuccess): ?>
  <div class="alert alert-success" role="status">Votre mot de passe a été modifié.</div>
<?php endif; ?>
  
<div class="admin-grid-2">
  <section class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Informations personnelles</h2>
    </div>
    <div class="admin-card-body">
      <form method="post" action="/profil">
        <div class="admin-field">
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

        <div class="admin-field">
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

        <div class="admin-form-actions">
          <button class="admin-btn admin-btn-primary" type="submit">Enregistrer les modifications</button>
        </div>
      </form>
    </div>
  </section>

  <section class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Changer le mot de passe</h2>
    </div>
    <div class="admin-card-body">
      <form method="post" action="/profil/mot-de-passe">
        <div class="admin-field">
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

        <div class="admin-field">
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

        <div class="admin-field">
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

        <div class="admin-form-actions">
          <button class="admin-btn admin-btn-primary" type="submit">Modifier le mot de passe</button>
        </div>
      </form>
    </div>
  </section>
</div>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
