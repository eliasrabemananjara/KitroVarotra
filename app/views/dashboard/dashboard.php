<?php
require_once __DIR__ . '/../partials/icons.php';

$pageTitle = 'Tableau de bord';
$pageSubtitle = 'Suivi des ventes, commandes validées et activité du jour.';
$activeNav = 'dashboard';
$pageActionsHtml = AuthController::can('orders.view')
    ? '<a class="admin-btn admin-btn-primary" href="/listeCommande">' . kv_icon('orders', 'kv-icon kv-icon-sm') . '<span>Gérer les commandes</span></a>'
    : '';

include __DIR__ . '/../partials/admin_layout_start.php';

$periodLabel = $periodLabels[$period] ?? 'Période';
?>

<section class="admin-kpi-grid" aria-label="Indicateurs clés">
  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Commandes validées</span>
      <span class="admin-kpi-icon is-brand"><?= kv_icon('check') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= $nombreCommandesValidees === null ? '—' : (int) $nombreCommandesValidees ?></p>
    <div class="admin-kpi-foot">
      <span class="kv-badge kv-badge-brand"><?= htmlspecialchars($periodLabel, ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  </article>

  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Chiffre d'affaires</span>
      <span class="admin-kpi-icon is-brand"><?= kv_icon('trending') ?></span>
    </div>
    <p class="admin-kpi-value kv-num">
      <?= $chiffreAffaires === null ? '—' : number_format((float) $chiffreAffaires, 0, ',', ' ') . ' Ar' ?>
    </p>
    <div class="admin-kpi-foot">
      <span>Commandes validées — <?= htmlspecialchars($periodLabel, ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  </article>

  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Commandes du jour</span>
      <span class="admin-kpi-icon"><?= kv_icon('calendar') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= (int) $nombreCommandesDuJour ?></p>
    <div class="admin-kpi-foot">
      <span>Enregistrées aujourd’hui</span>
    </div>
  </article>

  <article class="admin-kpi-card">
    <div class="admin-kpi-top">
      <span class="admin-kpi-label">Montant du jour</span>
      <span class="admin-kpi-icon"><?= kv_icon('wallet') ?></span>
    </div>
    <p class="admin-kpi-value kv-num"><?= number_format((float) $montantCommandesDuJour, 0, ',', ' ') ?> Ar</p>
    <div class="admin-kpi-foot">
      <span>Total cumulé du jour</span>
    </div>
  </article>
</section>

<section class="admin-card">
  <div class="admin-card-header">
    <div>
      <h2 class="admin-card-title">Filtrer le chiffre d’affaires</h2>
      <p class="admin-card-subtitle">La période sélectionnée s'applique au chiffre d'affaires des commandes validées.</p>
    </div>
  </div>
  <div class="admin-card-body">
    <form class="admin-filter-grid" method="get" action="/dashboard">
      <div class="col-span-4">
        <label class="form-label" for="period">Période</label>
        <select class="form-select" id="period" name="period">
          <?php foreach ($periodLabels as $periodValue => $label): ?>
            <option
              value="<?= htmlspecialchars($periodValue, ENT_QUOTES, 'UTF-8') ?>"
              <?= $period === $periodValue ? 'selected' : '' ?>
            ><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-span-3">
        <label class="form-label" for="date_from">Du</label>
        <input
          class="form-control"
          id="date_from"
          name="date_from"
          type="date"
          value="<?= htmlspecialchars($dateFrom, ENT_QUOTES, 'UTF-8') ?>"
        >
      </div>
      <div class="col-span-3">
        <label class="form-label" for="date_to">Au</label>
        <input
          class="form-control"
          id="date_to"
          name="date_to"
          type="date"
          value="<?= htmlspecialchars($dateTo, ENT_QUOTES, 'UTF-8') ?>"
        >
      </div>
      <div class="col-span-2 admin-filter-actions">
        <button class="admin-btn admin-btn-primary w-100" type="submit">
          <?= kv_icon('filter', 'kv-icon kv-icon-sm') ?>
          <span>Afficher</span>
        </button>
      </div>
    </form>

    <?php if ($error !== ''): ?>
      <div class="alert alert-danger" role="alert" style="margin-top: 16px; margin-bottom: 0;">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if ($chartData !== null): ?>
  <section class="admin-card">
    <div class="admin-card-header">
      <div>
        <h2 class="admin-card-title">Histogramme du chiffre d’affaires</h2>
        <p class="admin-card-subtitle">Survolez une barre pour lire le montant exact en Ariary.</p>
      </div>
      <span class="kv-badge kv-badge-neutral"><?= htmlspecialchars($periodLabel, ENT_QUOTES, 'UTF-8') ?></span>
    </div>
    <div class="admin-card-body">
      <?php if ($chartData === []): ?>
        <div class="admin-empty" role="status">
          <div class="admin-empty-icon"><?= kv_icon('trending') ?></div>
          <p style="margin: 0;">Aucune donnée pour cette période.</p>
        </div>
      <?php else: ?>
        <?php
          $plotLeft = 88;
          $plotTop = 24;
          $plotHeight = 220;
          $plotBottom = $plotTop + $plotHeight;
          $slotWidth = 72;
          $barWidth = 36;
          $chartWidth = max(560, $plotLeft + count($chartData) * $slotWidth + 24);
          $rawMaximum = max(array_column($chartData, 'value'));
          $axisMaximum = $rawMaximum > 0 ? $rawMaximum : 1;
          $ticks = $axisMaximum > 1
              ? [0, $axisMaximum / 2, $axisMaximum]
              : [0, $axisMaximum];
        ?>
        <div class="table-responsive">
          <svg
            viewBox="0 0 <?= $chartWidth ?> 326"
            role="img"
            aria-label="Histogramme du chiffre d’affaires des commandes validées"
            style="min-width: <?= $chartWidth ?>px; width: 100%; height: auto;"
          >
            <?php foreach ($ticks as $tick): ?>
              <?php $tickY = $plotBottom - ($tick / $axisMaximum * $plotHeight); ?>
              <line
                x1="<?= $plotLeft ?>"
                y1="<?= $tickY ?>"
                x2="<?= $chartWidth - 12 ?>"
                y2="<?= $tickY ?>"
                stroke="#e2e8f0"
                stroke-dasharray="4 4"
              />
              <text x="<?= $plotLeft - 10 ?>" y="<?= $tickY + 4 ?>" text-anchor="end" font-size="11.5" fill="#64748b">
                <?= number_format((float) $tick, 0, ',', ' ') ?>
              </text>
            <?php endforeach; ?>
            <line x1="<?= $plotLeft ?>" y1="<?= $plotTop ?>" x2="<?= $plotLeft ?>" y2="<?= $plotBottom ?>" stroke="#cbd5e1" />
            <line x1="<?= $plotLeft ?>" y1="<?= $plotBottom ?>" x2="<?= $chartWidth - 12 ?>" y2="<?= $plotBottom ?>" stroke="#cbd5e1" />
            <text
              x="18"
              y="<?= $plotTop + $plotHeight / 2 ?>"
              text-anchor="middle"
              font-size="11.5"
              fill="#64748b"
              transform="rotate(-90 18 <?= $plotTop + $plotHeight / 2 ?>)"
            >Valeurs (Ar)</text>
            <text x="<?= ($plotLeft + $chartWidth) / 2 ?>" y="316" text-anchor="middle" font-size="11.5" fill="#64748b">Périodes</text>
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
                  class="admin-chart-bar"
                  x="<?= $barX ?>"
                  y="<?= $barY ?>"
                  width="<?= $barWidth ?>"
                  height="<?= $barHeight ?>"
                  rx="6"
                  fill="#0f172a"
                  pointer-events="none"
                />
                <rect
                  x="<?= $barX ?>"
                  y="<?= $barY ?>"
                  width="<?= $barWidth ?>"
                  height="<?= min(5, $barHeight) ?>"
                  rx="2"
                  fill="#71cd14"
                  pointer-events="none"
                />
              <?php endif; ?>
              <text
                x="<?= $barX + $barWidth / 2 ?>"
                y="<?= $plotBottom + 20 ?>"
                text-anchor="middle"
                font-size="11"
                fill="#475569"
              ><?= htmlspecialchars($point['label'], ENT_QUOTES, 'UTF-8') ?></text>
            <?php endforeach; ?>
          </svg>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<section class="admin-card">
  <div class="admin-card-header">
    <div>
      <h2 class="admin-card-title">Commandes du jour</h2>
      <p class="admin-card-subtitle">Aperçu des commandes enregistrées aujourd’hui.</p>
    </div>
    <?php if (AuthController::can('orders.view')): ?>
      <a class="admin-btn admin-btn-outline admin-btn-sm" href="/listeCommande">Toutes les commandes</a>
    <?php endif; ?>
  </div>
  <?php if (empty($commandes)): ?>
    <div class="admin-card-body">
      <div class="admin-empty">
        <div class="admin-empty-icon"><?= kv_icon('orders') ?></div>
        <p style="margin: 0;">Aucune commande enregistrée aujourd’hui.</p>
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
            <th scope="col">Articles</th>
            <th scope="col">Statut</th>
            <th scope="col">Total</th>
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
              <td class="kv-num"><?= (int) $commande['nombreProduits'] ?></td>
              <td><span class="kv-badge <?= $badgeClass ?>"><?= htmlspecialchars($statutLabel, ENT_QUOTES, 'UTF-8') ?></span></td>
              <td class="admin-cell-primary kv-num"><?= number_format((float) $commande['total'], 0, ',', ' ') ?> Ar</td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/admin_layout_end.php'; ?>
