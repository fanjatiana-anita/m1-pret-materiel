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

  $description = "Fiche d'un équipement et historique de ses prêts.";
  $page = '';   // lien actif de la navigation
  require __DIR__ . '/inc/header.php';
?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
