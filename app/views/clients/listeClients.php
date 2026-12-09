<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clients</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <script src="/js/prevent-double-submit.js" defer></script>
</head>
<body class="bg-light">
<main class="container py-4">
  <header class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 mb-0">Clients</h1>
    <nav class="d-flex gap-2">
      <?php if (AuthController::can('clients.create')): ?>
        <a class="btn btn-primary" href="/clients/ajouter">Ajouter un client</a>
      <?php endif; ?>
    </nav>
  </header>

  <?php include __DIR__ . '/../partials/navigation.php'; ?>

  <?php if (!empty($success)): ?>
    <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>
  <?php if (!empty($erreur)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
  <?php endif; ?>

  <?php if (empty($clients)): ?>
    <div class="alert alert-info" role="status">Aucun client actif.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle bg-white">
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
              <td><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><?= htmlspecialchars($client['contact'], ENT_QUOTES, 'UTF-8') ?></td>
              <td class="text-nowrap">
                <?php if (AuthController::can('clients.update')): ?>
                  <a class="btn btn-sm btn-outline-primary" href="/clients/<?= (int) $client['id'] ?>/modifier">Modifier</a>
                <?php endif; ?>
                <?php if (AuthController::can('clients.delete')): ?>
                  <form class="d-inline" method="post" action="/clients/<?= (int) $client['id'] ?>/supprimer" data-prevent-double-submit onsubmit="return confirm('Mettre ce client à la corbeille ?');">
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
</body>
</html>
