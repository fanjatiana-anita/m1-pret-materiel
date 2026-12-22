<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();
  $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

  $pastille = [
    'Disponible'=> 'success',
    'Prêté'=> 'warning',
    'En panne'=> 'danger',
  ];

  $titre = 'Équipements';
  $description = 'Liste des équipements disponibles au prêt, avec leur état.';
  $page = 'liste';   // lien actif de la navigation
  require __DIR__ . '/inc/header.php';
?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
