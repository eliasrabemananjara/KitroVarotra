<?php
require_once __DIR__ . '/../partials/icons.php';

$sortUrl = static function (string $column) use (
    $search,
    $status,
    $dateFrom,
    $dateTo,
    $sort,
    $direction
): string {
    return '?' . http_build_query([
        'search' => $search,
        'status' => $status,
        'date_from' => $dateFrom,
        'date_to' => $dateTo,
        'sort' => $column,
        'direction' => $sort === $column && $direction === 'asc' ? 'desc' : 'asc'
    ]);
};

$totalOrders = count($commandes);
$pendingCount = 0;
$validatedCount = 0;
$totalAmount = 0.0;
foreach ($commandes as $cmd) {
    $totalAmount += (float) $cmd['total'];
    if (($cmd['statut'] ?? '') === 'En attente') {
        $pendingCount++;
    } elseif (($cmd['statut'] ?? '') === 'Validée') {
        $validatedCount++;
    }
}

$pageTitle = 'Liste des commandes';
$pageSubtitle = 'Suivi, validation, filtrage et gestion des commandes clients.';
$activeNav = 'commandes';
$pageActionsHtml = AuthController::can('orders.create')
    ? '<a class="admin-btn admin-btn-brand" href="/produits">' . kv_icon('plus', 'kv-icon kv-icon-sm') . '<span>Nouvelle commande</span></a>'
    : '';

include __DIR__ . '/../partials/admin_layout_start.php';
?>

<?php if (!empty($success)): ?>
  <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (!empty($erreur)): ?>
  <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="admin-kpi-grid" aria-label="Résumé des commandes affichées">
  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Commandes affichées</span>
      <span class="admin-kpi-icon"><?= kv_icon('orders') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= $totalOrders ?></p>
  </article>
  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">En attente</span>
      <span class="admin-kpi-icon"><?= kv_icon('calendar') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= $pendingCount ?></p>
  </article>
  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Validées</span>
      <span class="admin-kpi-icon is-brand"><?= kv_icon('check') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= $validatedCount ?></p>
  </article>
  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Montant total</span>
      <span class="admin-kpi-icon is-brand"><?= kv_icon('wallet') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= number_format($totalAmount, 0, ',', ' ') ?> Ar</p>
  </article>
</section>

<section class="admin-card">
  <div class="admin-card-header">
    <h2 class="admin-card-title">Filtres de recherche</h2>
  </div>
  <div class="admin-card-body">
    <form class="admin-filter-grid" method="get" action="/listeCommande" data-filter-form>
      <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
      <div class="col-span-4">
        <label class="form-label" for="search">Rechercher une commande</label>
        <input
          class="form-control"
          id="search"
          name="search"
          type="search"
          value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
          placeholder="N°, client, contact, statut ou produit"
          data-debounce-search
        >
      </div>
      <div class="col-span-2">
        <label class="form-label" for="status">Statut</label>
        <select class="form-select" id="status" name="status" data-submit-on-change>
          <option value="">Tous les statuts</option>
          <?php if ($status !== '' && !in_array($status, $statuses, true)): ?>
            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" selected><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endif; ?>
          <?php foreach ($statuses as $availableStatus): ?>
            <option
              value="<?= htmlspecialchars($availableStatus, ENT_QUOTES, 'UTF-8') ?>"
              <?= $status === $availableStatus ? 'selected' : '' ?>
            ><?= htmlspecialchars($availableStatus, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-span-2">
        <label class="form-label" for="date_from">Du</label>
        <input class="form-control" id="date_from" name="date_from" type="date" value="<?= htmlspecialchars($dateFrom, ENT_QUOTES, 'UTF-8') ?>" data-submit-on-change>
      </div>
      <div class="col-span-2">
        <label class="form-label" for="date_to">Au</label>
        <input class="form-control" id="date_to" name="date_to" type="date" value="<?= htmlspecialchars($dateTo, ENT_QUOTES, 'UTF-8') ?>" data-submit-on-change>
      </div>
      <div class="col-span-2 admin-filter-actions">
        <button class="admin-btn admin-btn-primary" type="submit">Filtrer</button>
        <a class="admin-btn admin-btn-outline" href="/listeCommande">Effacer</a>
      </div>
    </form>
  </div>
</section>

<section class="admin-card">
  <div class="admin-card-header">
    <div>
      <h2 class="admin-card-title">Historique des commandes</h2>
      <p class="admin-card-subtitle"><?= $totalOrders ?> commande(s) trouvée(s)</p>
    </div>
  </div>
  <?php if (empty($commandes)): ?>
    <div class="admin-card-body">
      <div class="admin-empty" role="status">
        <div class="admin-empty-icon"><?= kv_icon('orders') ?></div>
        <p style="margin: 0;">Aucune commande ne correspond à ces critères.</p>
      </div>
    </div>
  <?php else: ?>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th scope="col" aria-sort="<?= $sort === 'id' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('id'), ENT_QUOTES, 'UTF-8') ?>">N°<?= $sort === 'id' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'dateCommande' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('dateCommande'), ENT_QUOTES, 'UTF-8') ?>">Date<?= $sort === 'dateCommande' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'nomClient' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('nomClient'), ENT_QUOTES, 'UTF-8') ?>">Client<?= $sort === 'nomClient' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'contactClient' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('contactClient'), ENT_QUOTES, 'UTF-8') ?>">Contact<?= $sort === 'contactClient' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'statut' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('statut'), ENT_QUOTES, 'UTF-8') ?>">Statut<?= $sort === 'statut' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'nombreProduits' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('nombreProduits'), ENT_QUOTES, 'UTF-8') ?>">Articles<?= $sort === 'nombreProduits' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col" aria-sort="<?= $sort === 'total' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' ?>">
              <a href="<?= htmlspecialchars($sortUrl('total'), ENT_QUOTES, 'UTF-8') ?>">Total<?= $sort === 'total' ? ($direction === 'asc' ? ' &uarr;' : ' &darr;') : '' ?></a>
            </th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($commandes as $commande): ?>
            <?php
              $statutLabel = (string) $commande['statut'];
              $badgeClass = 'kv-badge-neutral';
              if ($statutLabel === 'Validée') {
                  $badgeClass = 'kv-badge-success';
              } elseif ($statutLabel === 'Refusée') {
                  $badgeClass = 'kv-badge-danger';
              } elseif ($statutLabel === 'En attente') {
                  $badgeClass = 'kv-badge-warning';
              }
            ?>
            <tr>
              <td class="admin-cell-primary kv-num">#<?= (int) $commande['id'] ?></td>
              <td class="kv-num"><?= htmlspecialchars($commande['dateCommande'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="admin-cell-primary"><?= htmlspecialchars($commande['nomClient'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($commande['contactClient'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><span class="kv-badge <?= $badgeClass ?>"><?= htmlspecialchars($statutLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
              <td class="kv-num"><?= (int) $commande['nombreProduits'] ?></td>
              <td class="admin-cell-primary kv-num"><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</td>
              <td class="text-nowrap">
                <div class="admin-table-actions">
                  <?php if (AuthController::can('orders.status') && $commande['statut'] === 'En attente'): ?>
                    <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/statut" data-prevent-double-submit>
                      <input type="hidden" name="status" value="validee">
                      <button class="admin-btn admin-btn-success admin-btn-sm" type="submit" aria-label="Valider la commande #<?= (int) $commande['id'] ?>">Valider</button>
                    </form>
                    <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/statut" data-prevent-double-submit>
                      <input type="hidden" name="status" value="refusee">
                      <button class="admin-btn admin-btn-outline-danger admin-btn-sm" type="submit" aria-label="Refuser la commande #<?= (int) $commande['id'] ?>">Refuser</button>
                    </form>
                  <?php endif; ?>
                  <?php if (AuthController::can('orders.delete')): ?>
                    <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/supprimer" data-prevent-double-submit>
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

<script>
  (function () {
    const form = document.querySelector('[data-filter-form]');
    const search = form.querySelector('[data-debounce-search]');
    let timeout;

    search.addEventListener('input', function () {
      window.clearTimeout(timeout);
      timeout = window.setTimeout(function () {
        form.submit();
      }, 400);
    });

    form.querySelectorAll('[data-submit-on-change]').forEach(function (filter) {
      filter.addEventListener('change', function () {
        window.clearTimeout(timeout);
        form.submit();
      });
    });
  }());
</script>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
