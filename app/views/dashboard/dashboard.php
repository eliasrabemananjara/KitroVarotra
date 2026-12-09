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
        <div class="row g-3">
          <div class="col-md-6">
            <section class="card h-100">
              <div class="card-body">
                <h3 class="h6 text-muted">Commandes validées — <?= htmlspecialchars($periodLabels[$period], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="display-6 mb-0"><?= $nombreCommandesValidees ?></p>
              </div>
            </section>
          </div>
          <div class="col-md-6">
            <section class="card h-100">
              <div class="card-body">
                <h3 class="h6 text-muted">Chiffre d’affaires — <?= htmlspecialchars($periodLabels[$period], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="display-6 mb-0"><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</p>
              </div>
            </section>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <div class="row g-3 mb-4">
    <div class="col-md-6">
      <section class="card h-100">
        <div class="card-body">
          <h2 class="h6 text-muted">Commandes du jour</h2>
          <p class="display-6 mb-0"><?= $nombreCommandesDuJour ?></p>
        </div>
      </section>
    </div>
    <div class="col-md-6">
      <section class="card h-100">
        <div class="card-body">
          <h2 class="h6 text-muted">Montant des commandes du jour</h2>
          <p class="display-6 mb-0"><?= number_format($montantCommandesDuJour, 0, ',', ' ') ?> Ar</p>
        </div>
      </section>
    </div>
  </div>
</main>
</body>
</html>