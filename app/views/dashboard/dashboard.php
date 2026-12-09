<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tableau de bord</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="mb-4">
    <h1 class="h2 mb-0">Tableau de bord</h1>
  </header>
  <?php include __DIR__ . '/../partials/navigation.php'; ?>
  <section class="card mb-4">
    <div class="card-body">
      <h2 class="h4">Chiffre d’affaires</h2>
      <form class="row g-3 align-items-end mb-3" method="get" action="/dashboard">
        <div class="col-md-4">
          <label class="form-label" for="period">Période</label>
          <select class="form-select" id="period" name="period">
            <?php foreach ($periodLabels as $periodValue => $periodLabel): ?>
              <option
                value="<?= htmlspecialchars($periodValue, ENT_QUOTES, 'UTF-8') ?>"
                <?= $period === $periodValue ? 'selected' : '' ?>
              ><?= htmlspecialchars($periodLabel, ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label" for="date_from">Du</label>
          <input
            class="form-control"
            id="date_from"
            name="date_from"
            type="date"
            value="<?= htmlspecialchars($dateFrom, ENT_QUOTES, 'UTF-8') ?>"
          >
        </div>
        <div class="col-md-3">
          <label class="form-label" for="date_to">Au</label>
          <input
            class="form-control"
            id="date_to"
            name="date_to"
            type="date"
            value="<?= htmlspecialchars($dateTo, ENT_QUOTES, 'UTF-8') ?>"
          >
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary" type="submit">Afficher</button>
        </div>
      </form>
      <p class="text-muted">La période sélectionnée s’applique au chiffre d’affaires des commandes validées.</p>
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <?php if ($chiffreAffaires !== null): ?>
        <p class="display-6 mb-1"><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</p>
        <p class="text-muted mb-0"><?= htmlspecialchars($periodLabels[$period], ENT_QUOTES, 'UTF-8') ?></p>
      <?php endif; ?>
    </div>
  </section>
  <section class="card">
    <div class="card-body">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h4 mb-0">Commandes du jour</h2>
        <span class="badge bg-primary"><?= count($commandes) ?> commande(s)</span>
      </div>
  </section>
</main>
</body>
</html>