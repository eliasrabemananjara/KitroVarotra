<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des commandes</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Liste des commandes</h1>
    <a class="btn btn-outline-secondary" href="/accueil">Retour à l’accueil</a>
  </header>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (empty($commandes)): ?>
    <div class="alert alert-info">Aucune commande n’a été enregistrée.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
        <thead>
          <tr>
            <th>N°</th>
            <th>Date</th>
            <th>Client</th>
            <th>Contact</th>
            <th>Statut</th>
            <th>Articles</th>
            <th>Total</th>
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
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</main>
</body>
</html>
