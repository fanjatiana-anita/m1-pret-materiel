<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fiche du vidéoprojecteur VP-001 et historique de ses prêts.">
  <title>Vidéoprojecteur | Prêt de matériel</title>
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
            <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>

    <div class="card mt-3">
      <div class="card-body">
        <h2 class="card-title h4">
          VP-001 · Vidéoprojecteur
          <span class="badge text-bg-success">Disponible</span>
        </h2>
        <p class="card-text">Salle B12 · acheté en 2023</p>
        <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <h3 class="h5 mt-4">Historique des prêts</h3>
    <ul class="list-group">
      <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
      <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="container border-top mt-4 py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
