<?php
// Partie commune du haut de toutes les pages.
// Variables à définir dans la page AVANT le require :
//   $titre       : titre affiché dans l'onglet
//   $description : texte de la balise meta description
//   $page        : page courante ('index', 'liste' ou 'formulaire') pour le lien actif

// Liens de la navigation : nom de la page => texte du lien
$liens = [
  'index'      => 'Accueil',
  'liste'      => 'Équipements',
  'formulaire' => 'Nouveau prêt',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= e($description ?? '') ?>">
  <title><?= e($titre ?? 'Accueil') ?> | Prêt de matériel</title>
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
            <?php foreach ($liens as $nom => $texte): ?>
              <?php if (($page ?? '') === $nom): ?>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?= $nom ?>.php"><?= e($texte) ?></a></li>
              <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="<?= $nom ?>.php"><?= e($texte) ?></a></li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
