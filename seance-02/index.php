<?php
  require __DIR__ . '/inc/db.php';

  $titre = 'Accueil';
  $description = "Application de prêt de matériel de l'ITUniversity : voir les équipements et enregistrer un prêt.";
  $page = 'index';   // lien actif de la navigation
  require __DIR__ . '/inc/header.php';
?>
    <h2>Bienvenue</h2>
    <p>Cette application permet de consulter le matériel disponible et d'enregistrer un prêt.</p>
    <a href="liste.php" class="btn btn-outline-primary">Voir les équipements</a>
    <a href="formulaire.php" class="btn btn-primary">Nouveau prêt</a>
<?php require __DIR__ . '/inc/footer.php'; ?>
