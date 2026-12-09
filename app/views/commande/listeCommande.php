<?php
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des commandes</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Liste des commandes</h1>
  </header>

  <?php include __DIR__ . '/../partials/navigation.php'; ?>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <form class="row g-3 align-items-end mb-4" method="get" action="/listeCommande" data-filter-form>
    <input type="hidden" name="sort" value="<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="direction" value="<?= htmlspecialchars($direction, ENT_QUOTES, 'UTF-8') ?>">
    <div class="col-md-4">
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
    <div class="col-md-2">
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
    <div class="col-md-2">
      <label class="form-label" for="date_from">Du</label>
      <input class="form-control" id="date_from" name="date_from" type="date" value="<?= htmlspecialchars($dateFrom, ENT_QUOTES, 'UTF-8') ?>" data-submit-on-change>
    </div>
    <div class="col-md-2">
      <label class="form-label" for="date_to">Au</label>
      <input class="form-control" id="date_to" name="date_to" type="date" value="<?= htmlspecialchars($dateTo, ENT_QUOTES, 'UTF-8') ?>" data-submit-on-change>
    </div>
    <div class="col-md-2 d-flex gap-2">
      <button class="btn btn-primary" type="submit">Filtrer</button>
      <a class="btn btn-outline-secondary" href="/listeCommande">Effacer</a>
    </div>
  </form>

  <?php if (empty($commandes)): ?>
    <div class="alert alert-info" role="status">Aucune commande ne correspond à ces critères.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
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
            <tr>
              <td><?= (int) $commande['id'] ?></td>
              <td><?= htmlspecialchars($commande['dateCommande'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($commande['nomClient'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($commande['contactClient'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($commande['statut'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= (int) $commande['nombreProduits'] ?></td>
              <td><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</td>
              <td class="text-nowrap">
                <?php if (AuthController::can('orders.status') && $commande['statut'] === 'En attente'): ?>
                  <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/statut" data-prevent-double-submit>
                    <input type="hidden" name="status" value="validee">
                    <button class="btn btn-sm btn-success" type="submit" aria-label="Valider la commande #<?= (int) $commande['id'] ?>">Valider</button>
                  </form>
                  <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/statut" data-prevent-double-submit>
                    <input type="hidden" name="status" value="refusee">
                    <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Refuser la commande #<?= (int) $commande['id'] ?>">Refuser</button>
                  </form>
                <?php endif; ?>
                <?php if (AuthController::can('orders.delete')): ?>
                  <form class="d-inline" method="post" action="/commande/<?= (int) $commande['id'] ?>/supprimer" data-prevent-double-submit>
                    <button class="btn btn-sm btn-outline-danger" type="submit">Mettre à la corbeille</button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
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
</body>
</html>
