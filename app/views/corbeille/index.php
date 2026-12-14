<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = 'Corbeille';
$pageSubtitle = 'Restaurez ou supprimez définitivement les éléments archivés.';
$activeNav = 'corbeille';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="alert alert-info" role="note">
  La suppression définitive d’une commande supprime aussi ses lignes. Un produit ou un client lié à une commande ne peut pas être supprimé définitivement.
</div>

<section class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Produits</h2>
    <span class="kv-badge kv-badge-neutral kv-num"><?= count($produits) ?></span>
  </div>
  <?php if (empty($produits)): ?>
    <div class="admin-card-body">
      <div class="admin-empty">
        <p style="margin: 0;">Aucun produit dans la corbeille.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">Nom</th>
            <th scope="col">Catégorie</th>
            <th scope="col">Prix</th>
            <th scope="col">Supprimé le</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($produits as $produit): ?>
            <tr>
              <td class="admin-cell-primary"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><span class="kv-badge kv-badge-neutral"><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></span></td>
              <td class="kv-num"><?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar</td>
              <td class="kv-num"><?= htmlspecialchars($produit['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-nowrap">
                <div class="admin-table-actions">
                  <form class="d-inline" method="post" action="/corbeille/produits/<?= (int) $produit['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="admin-btn admin-btn-outline admin-btn-sm" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/produits/<?= (int) $produit['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement ce produit ?');">
                    <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">Supprimer définitivement</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<section class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Commandes</h2>
    <span class="kv-badge kv-badge-neutral kv-num"><?= count($commandes) ?></span>
  </div>
  <?php if (empty($commandes)): ?>
    <div class="admin-card-body">
      <div class="admin-empty">
        <p style="margin: 0;">Aucune commande dans la corbeille.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">N°</th>
            <th scope="col">Date</th>
            <th scope="col">Client</th>
            <th scope="col">Statut</th>
            <th scope="col">Total</th>
            <th scope="col">Supprimé le</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($commandes as $commande): ?>
            <tr>
              <td class="admin-cell-primary kv-num">#<?= (int) $commande['id'] ?></td>
              <td class="kv-num"><?= htmlspecialchars($commande['dateCommande'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="admin-cell-primary"><?= htmlspecialchars($commande['nomClient'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><span class="kv-badge kv-badge-neutral"><?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?></span></td>
              <td class="kv-num"><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</td>
              <td class="kv-num"><?= htmlspecialchars($commande['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-nowrap">
                <div class="admin-table-actions">
                  <form class="d-inline" method="post" action="/corbeille/commandes/<?= (int) $commande['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="admin-btn admin-btn-outline admin-btn-sm" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/commandes/<?= (int) $commande['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement cette commande et ses lignes ?');">
                    <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">Supprimer définitivement</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<section class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Clients</h2>
    <span class="kv-badge kv-badge-neutral kv-num"><?= count($clients) ?></span>
  </div>
  <?php if (empty($clients)): ?>
    <div class="admin-card-body">
      <div class="admin-empty">
        <p style="margin: 0;">Aucun client dans la corbeille.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col">Nom</th>
            <th scope="col">Contact</th>
            <th scope="col">Commandes liées</th>
            <th scope="col">Supprimé le</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $client): ?>
            <tr>
              <td class="admin-cell-primary"><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($client['contact'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="kv-num"><?= (int) $client['nombreCommandes'] ?></td>
              <td class="kv-num"><?= htmlspecialchars($client['deleted_at'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-nowrap">
                <div class="admin-table-actions">
                  <form class="d-inline" method="post" action="/corbeille/clients/<?= (int) $client['id'] ?>/restaurer" data-prevent-double-submit>
                    <button class="admin-btn admin-btn-outline admin-btn-sm" type="submit">Restaurer</button>
                  </form>
                  <form
                    class="d-inline"
                    method="post"
                    action="/corbeille/clients/<?= (int) $client['id'] ?>/supprimer-definitivement"
                    data-prevent-double-submit
                    onsubmit="return confirm('Supprimer définitivement ce client ?');">
                    <button class="admin-btn admin-btn-danger admin-btn-sm" type="submit">Supprimer définitivement</button>
                  </form>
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
