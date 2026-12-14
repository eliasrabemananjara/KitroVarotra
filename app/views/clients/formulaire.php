<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = $formTitle;
$pageSubtitle = 'Les coordonnées du client sont aussi affichées sur ses commandes liées.';
$activeNav = 'clients';
$pageActionsHtml = '<a class="admin-btn admin-btn-outline" href="/clients">' . kv_icon('arrow-left', 'kv-icon kv-icon-sm') . '<span>Retour aux clients</span></a>';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<section class="admin-card admin-form-narrow">
  <div class="admin-card-header">
    <h2 class="admin-card-title"><?= htmlspecialchars($formTitle, ENT_QUOTES, 'UTF-8') ?></h2>
  </div>
  <div class="admin-card-body">
    <form method="post" action="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>" data-prevent-double-submit>
      <div class="admin-field">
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

      <div class="admin-field">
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

      <div class="admin-form-actions">
        <button class="admin-btn admin-btn-primary" type="submit"><?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?></button>
        <a class="admin-btn admin-btn-outline" href="/clients">Annuler</a>
      </div>
    </form>
  </div>
</section>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
