<?php
require_once __DIR__ . '/../partials/icons.php';

function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }

$pageTitle = 'Créer un compte';
$pageSubtitle = 'Création d’un nouveau compte utilisateur ou collaborateur.';
$activeNav = 'register';
$includeValidationAjax = true;

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<section class="admin-card admin-form-narrow">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Inscription utilisateur</h2>
  </div>
  <div class="admin-card-body">
    <?php if (!empty($success)): ?>
      <div class="alert alert-success">
        Inscription réussie. <a href="/login" style="text-decoration: underline;">Connectez-vous</a>.
      </div>
    <?php endif; ?>

    <form id="registerForm" method="post" action="/register" novalidate>
      <div id="formStatus" class="alert d-none"></div>

      <div class="admin-grid-2">
        <div class="admin-field">
          <label for="nom" class="form-label">Nom</label>
          <input id="nom" name="nom" type="text" minlength="2" maxlength="100" required class="form-control <?= cls_invalid($errors,'nom') ?>" value="<?= e($values['nom'] ?? '') ?>">
          <div class="invalid-feedback" id="nomError"><?= e($errors['nom'] ?? '') ?></div>
        </div>

        <div class="admin-field">
          <label for="prenom" class="form-label">Prénom</label>
          <input id="prenom" name="prenom" type="text" minlength="2" maxlength="100" required class="form-control <?= cls_invalid($errors,'prenom') ?>" value="<?= e($values['prenom'] ?? '') ?>">
          <div class="invalid-feedback" id="prenomError"><?= e($errors['prenom'] ?? '') ?></div>
        </div>
      </div>

      <div class="admin-grid-2">
        <div class="admin-field">
          <label for="email" class="form-label">Email</label>
          <input id="email" name="email" type="email" maxlength="100" required class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>">
          <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
        </div>

        <div class="admin-field">
          <label for="telephone" class="form-label">Téléphone</label>
          <input id="telephone" name="telephone" type="tel" inputmode="numeric" required class="form-control <?= cls_invalid($errors,'telephone') ?>" value="<?= e($values['telephone'] ?? '') ?>">
          <div class="invalid-feedback" id="telephoneError"><?= e($errors['telephone'] ?? '') ?></div>
        </div>
      </div>

      <div class="admin-grid-2">
        <div class="admin-field">
          <label for="password" class="form-label">Mot de passe</label>
          <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password" class="form-control <?= cls_invalid($errors,'password') ?>">
          <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
        </div>

        <div class="admin-field">
          <label for="confirm_password" class="form-label">Confirmation</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="8" required autocomplete="new-password" class="form-control <?= cls_invalid($errors,'confirm_password') ?>">
          <div class="invalid-feedback" id="confirmPasswordError"><?= e($errors['confirm_password'] ?? '') ?></div>
        </div>
      </div>

      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit">
          <?= kv_icon('user-plus', 'kv-icon kv-icon-sm') ?>
          <span>S'inscrire</span>
        </button>
      </div>
    </form>
  </div>
</section>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
