<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // Couleur de la pastille pour chaque état (sert aussi de liste des états autorisés)
  $pastille = [
    'Disponible'=> 'success',
    'Prêté'=> 'warning',
    'En panne'=> 'danger',
  ];

  // Expérience A, version vulnérable (concaténation) : NE PAS utiliser
  // $sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";
  // $equipements = $pdo->query($sql)->fetchAll();

  // Défi B : recherche par désignation et par état, combinables
  $q    = trim($_GET['q'] ?? '');
  $etat = $_GET['etat'] ?? '';
  if (!array_key_exists($etat, $pastille)) {
    $etat = '';   // état inconnu (URL modifiée) : on l'ignore
  }

  $conditions = [];   // morceaux de SQL écrits par moi, jamais par l'utilisateur
  $parametres = [];   // valeurs saisies, envoyées à part avec execute

  if ($q !== '') {
    $conditions[] = 'designation LIKE :q';
    $parametres['q'] = '%' . $q . '%';
  }
  if ($etat !== '') {
    $conditions[] = 'etat = :etat';
    $parametres['etat'] = $etat;
  }

  $sql = 'SELECT * FROM equipements';
  if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
  }
  $sql .= ' ORDER BY reference';

  $requete = $pdo->prepare($sql);
  $requete->execute($parametres);
  $equipements = $requete->fetchAll();

  $titre = 'Équipements';
  $description = 'Liste des équipements disponibles au prêt, avec leur état.';
  $page = 'liste';   // lien actif de la navigation
  require __DIR__ . '/inc/header.php';
?>
    <h2>Équipements</h2>

    <form method="get" action="liste.php" class="row g-2 align-items-end mb-3">
      <div class="col-md-6">
        <label for="q" class="form-label">Désignation</label>
        <input type="search" id="q" name="q" class="form-control" value="<?= e($q) ?>">
      </div>
      <div class="col-md-4">
        <label for="etat" class="form-label">État</label>
        <select id="etat" name="etat" class="form-select">
          <option value="">Tous les états</option>
          <?php foreach ($pastille as $nomEtat => $couleur): ?>
            <option value="<?= e($nomEtat) ?>" <?= $nomEtat === $etat ? 'selected' : '' ?>><?= e($nomEtat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary w-100">Rechercher</button>
      </div>
    </form>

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
