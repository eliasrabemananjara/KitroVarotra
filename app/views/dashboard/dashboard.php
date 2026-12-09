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
      <p class="text-muted">La période sélectionnée s'applique au chiffre d'affaires des commandes validées.</p>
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
                <h3 class="h6 text-muted">Chiffre d'affaires — <?= htmlspecialchars($periodLabels[$period], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="display-6 mb-0"><?= number_format($chiffreAffaires, 0, ',', ' ') ?> Ar</p>
              </div>
            </section>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
  <?php if ($chartData !== null): ?>
    <section class="card mb-4">
      <div class="card-body">
        <h2 class="h4">Histogramme du chiffre d’affaires</h2>
        <?php if ($chartData === []): ?>
          <p class="text-muted mb-0" role="status">Aucune donnée pour cette période.</p>
        <?php else: ?>
          <?php
            $plotLeft = 85;
            $plotTop = 25;
            $plotHeight = 220;
            $plotBottom = $plotTop + $plotHeight;
            $slotWidth = 70;
            $barWidth = 38;
            $chartWidth = $plotLeft + count($chartData) * $slotWidth + 20;
            $rawMaximum = max(array_column($chartData, 'value'));
            $axisMaximum = $rawMaximum > 0 ? $rawMaximum : 1;
            $ticks = $axisMaximum > 1
                ? [0, $axisMaximum / 2, $axisMaximum]
                : [0, $axisMaximum];
          ?>
          <p class="text-muted">Survolez une barre pour lire sa valeur exacte.</p>
          <div class="table-responsive">
            <svg
              viewBox="0 0 <?= $chartWidth ?> 330"
              role="img"
              aria-label="Histogramme du chiffre d’affaires des commandes validées"
              style="min-width: <?= $chartWidth ?>px; width: 100%; height: auto;"
            >
              <?php foreach ($ticks as $tick): ?>
                <?php $tickY = $plotBottom - ($tick / $axisMaximum * $plotHeight); ?>
                <line
                  x1="<?= $plotLeft ?>"
                  y1="<?= $tickY ?>"
                  x2="<?= $chartWidth - 10 ?>"
                  y2="<?= $tickY ?>"
                  stroke="#dee2e6"
                />
                <text x="<?= $plotLeft - 8 ?>" y="<?= $tickY + 4 ?>" text-anchor="end" font-size="12" fill="#6c757d">
                  <?= number_format((float) $tick, 0, ',', ' ') ?>
                </text>
              <?php endforeach; ?>
              <line x1="<?= $plotLeft ?>" y1="<?= $plotTop ?>" x2="<?= $plotLeft ?>" y2="<?= $plotBottom ?>" stroke="#6c757d" />
              <line x1="<?= $plotLeft ?>" y1="<?= $plotBottom ?>" x2="<?= $chartWidth - 10 ?>" y2="<?= $plotBottom ?>" stroke="#6c757d" />
              <text
                x="18"
                y="<?= $plotTop + $plotHeight / 2 ?>"
                text-anchor="middle"
                font-size="12"
                fill="#6c757d"
                transform="rotate(-90 18 <?= $plotTop + $plotHeight / 2 ?>)"
              >Valeurs (Ar)</text>
              <text x="<?= ($plotLeft + $chartWidth) / 2 ?>" y="320" text-anchor="middle" font-size="12" fill="#6c757d">Périodes</text>
              <?php foreach ($chartData as $index => $point): ?>
                <?php
                  $barX = $plotLeft + $index * $slotWidth + ($slotWidth - $barWidth) / 2;
                  $barHeight = (float) $point['value'] / $axisMaximum * $plotHeight;
                  $barY = $plotBottom - $barHeight;
                  $tooltip = $point['label'] . ' : ' . number_format((float) $point['value'], 0, ',', ' ') . ' Ar';
                ?>
                <rect
                  x="<?= $barX ?>"
                  y="<?= $plotTop ?>"
                  width="<?= $barWidth ?>"
                  height="<?= $plotHeight ?>"
                  fill="#ffffff"
                  fill-opacity="0"
                  tabindex="0"
                >
                  <title><?= htmlspecialchars($tooltip, ENT_QUOTES, 'UTF-8') ?></title>
                </rect>
                <?php if ($barHeight > 0): ?>
                  <rect
                    x="<?= $barX ?>"
                    y="<?= $barY ?>"
                    width="<?= $barWidth ?>"
                    height="<?= $barHeight ?>"
                    rx="3"
                    fill="#0d6efd"
                    pointer-events="none"
                  />
                <?php endif; ?>
                <text
                  x="<?= $barX + $barWidth / 2 ?>"
                  y="<?= $plotBottom + 20 ?>"
                  text-anchor="middle"
                  font-size="11"
                  fill="#495057"
                ><?= htmlspecialchars($point['label'], ENT_QUOTES, 'UTF-8') ?></text>
              <?php endforeach; ?>
            </svg>
          </div>
        <?php endif; ?>
      </div>
    </section>
  <?php endif; ?>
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