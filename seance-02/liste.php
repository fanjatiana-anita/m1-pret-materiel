<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

  $pastille = [
    'Disponible'=> 'success',
    'Prêté'=> 'warning',
    'En panne'=> 'danger',
  ];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Liste des équipements disponibles au prêt, avec leur état.">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <h1 class="navbar-brand mb-0">Prêt de matériel</h1>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2>Équipements</h2>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>

          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4">Aucun équipement</td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
              <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge text-bg-<?= e($pastille[$eq['etat']]) ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <footer class="container border-top mt-4 py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>