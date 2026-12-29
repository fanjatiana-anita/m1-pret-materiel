<?php
$liens = [
    '/'              => 'Accueil',
    '/equipements'   => 'Équipements',
    '/prets/nouveau' => 'Nouveau prêt',
    '/prets/retards' => 'Retards',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Application de prêt de matériel : équipements, fiches et prêts.">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav">
            <?php foreach ($liens as $lien => $texte): ?>
              <li class="nav-item">
                <?php if (lien_actif($lien)): ?>
                  <a class="nav-link active" aria-current="page" href="<?= url($lien) ?>"><?= e($texte) ?></a>
                <?php else: ?>
                  <a class="nav-link" href="<?= url($lien) ?>"><?= e($texte) ?></a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
<?= $contenu ?>
  </main>

  <footer class="container border-top mt-4 py-3">
    <p class="text-center text-body-secondary mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
