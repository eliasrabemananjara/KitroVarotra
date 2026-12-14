<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = 'Clients';
$pageSubtitle = 'Répertoire des clients actifs et gestion de leurs coordonnées.';
$activeNav = 'clients';
$pageActionsHtml = AuthController::can('clients.create')
    ? '<a class="admin-btn admin-btn-brand" href="/clients/ajouter">' . kv_icon('plus', 'kv-icon kv-icon-sm') . '<span>Ajouter un client</span></a>'
    : '';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="admin-card">
  <div class="admin-card-header">
    <div>
      <h2 class="admin-card-title">Clients actifs</h2>
      <p class="admin-card-subtitle"><?= count($clients) ?> fiche(s) enregistrée(s)</p>
    </div>
  </div>
  <?php if (empty($clients)): ?>
    <div class="admin-card-body">
      <div class="admin-empty" role="status">
        <div class="admin-empty-icon"><?= kv_icon('clients') ?></div>
        <p style="margin: 0;">Aucun client actif.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">Nom</th>
            <th scope="col">Contact</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $client): ?>
            <tr>
              <td class="admin-cell-primary"><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($client['contact'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-nowrap">
                <div class="admin-table-actions">
                  <?php if (AuthController::can('clients.update')): ?>
                    <a class="admin-btn admin-btn-outline admin-btn-sm" href="/clients/<?= (int) $client['id'] ?>/modifier">Modifier</a>
                  <?php endif; ?>
                  <?php if (AuthController::can('clients.delete')): ?>
                    <form class="d-inline" method="post" action="/clients/<?= (int) $client['id'] ?>/supprimer" data-prevent-double-submit onsubmit="return confirm('Mettre ce client à la corbeille ?');">
                      <button class="admin-btn admin-btn-outline-danger admin-btn-sm" type="submit">Mettre à la corbeille</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
