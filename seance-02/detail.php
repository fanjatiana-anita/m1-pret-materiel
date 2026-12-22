<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $id = (int) ($_GET['id'] ?? 0);

  // Requête préparée : l'id ne se colle jamais directement dans le SQL
  $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
  $requete->execute(['id' => $id]);
  $equipement = $requete->fetch();   // false si aucun équipement

  if ($equipement) {
    // Historique : le prêt le plus récent en premier
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
    $requete->execute(['id' => $id]);
    $historiquePret = $requete->fetchAll();
  } else {
    http_response_code(404);   // id invalide ou inexistant
    $historiquePret = [];
  }

  $pastille = [
    'Disponible' => 'success',
    'Prêté'      => 'warning',
    'En panne'   => 'danger',
  ];
  $titre = $equipement ? $equipement['designation'] : 'Équipement introuvable';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Fiche d'un équipement et historique de ses prêts.">
  <title><?= e($titre) ?> | Prêt de matériel</title>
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

    <?php if (!$equipement): ?>
      <div class="alert alert-danger mt-3">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card mt-3">
        <div class="card-body">
          <h2 class="card-title h4">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <span class="badge text-bg-<?= e($pastille[$equipement['etat']]) ?>"><?= e($equipement['etat']) ?></span>
          </h2>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h3 class="h5 mt-4">Historique des prêts</h3>
      <ul class="list-group">
        <?php if (empty($historiquePret)): ?>
          <li class="list-group-item">Aucun prêt pour cet équipement</li>
        <?php else: ?>
          <?php foreach ($historiquePret as $pret): ?>
            <li class="list-group-item">
              <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> →
              <?php if ($pret['date_retour_effective'] !== null): ?>
                rendu le <?= e($pret['date_retour_effective']) ?>
              <?php else: ?>
                retour prévu le <?= e($pret['date_retour_prevue']) ?> (en cours)
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    <?php endif; ?>
  </main>

  <footer class="container border-top mt-4 py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
