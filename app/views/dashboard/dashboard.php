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