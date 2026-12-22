<?php
  require __DIR__ . '/inc/db.php';

  $pdo = connecter();

  // Valeurs du formulaire (vides au départ)
  $valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (int) ($_GET['equipement'] ?? 0),  // présélection avec ?equipement=3
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
  ];
  $erreurs = [];

  // Le formulaire vient d'être envoyé
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs['emprunteur']  = trim($_POST['emprunteur'] ?? '');
    $valeurs['email']       = trim($_POST['email'] ?? '');
    $valeurs['equipement']  = (int) ($_POST['equipement'] ?? 0);
    $valeurs['date_sortie'] = $_POST['date_sortie'] ?? '';
    $valeurs['date_retour'] = $_POST['date_retour'] ?? '';
    $valeurs['remarques']   = trim($_POST['remarques'] ?? '');

    // Validation côté serveur
    if ($valeurs['emprunteur'] === '') {
      $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
      $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
      $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
      $erreurs[] = 'Le retour prévu ne peut pas être avant la date de sortie.';
    }

    // L'équipement doit exister et être disponible (vérifié dans la base)
    $requete = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'");
    $requete->execute(['id' => $valeurs['equipement']]);
    if ($requete->fetchColumn() == 0) {
      $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    // Tout est valide : on enregistre le prêt et on change l'état, ensemble
    if (empty($erreurs)) {
      $pdo->beginTransaction();
      try {
        $requete = $pdo->prepare(
          'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
           VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
        );
        $requete->execute([
          'equipement_id'      => $valeurs['equipement'],
          'emprunteur'         => $valeurs['emprunteur'],
          'email'              => $valeurs['email'],
          'date_sortie'        => $valeurs['date_sortie'],
          'date_retour_prevue' => $valeurs['date_retour'],
          'remarques'          => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
        ]);

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $requete->execute(['id' => $valeurs['equipement']]);

        $pdo->commit();
      } catch (PDOException $ex) {
        $pdo->rollBack();   // on annule tout si une des deux requêtes échoue
        throw $ex;
      }

      // Redirection vers la fiche de l'équipement : F5 ne renverra pas le formulaire une 2e fois
      header('Location: detail.php?id=' . $valeurs['equipement']);
      exit;
    }
  }

  // Liste déroulante : seulement les équipements disponibles
  $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

  $titre = 'Nouveau prêt';
  $description = 'Formulaire pour enregistrer un nouveau prêt de matériel.';
  $page = 'formulaire';   // lien actif de la navigation
  require __DIR__ . '/inc/header.php';
?>
    <h2>Nouveau prêt</h2>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post">
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= e($valeurs['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] == $valeurs['equipement'] ? 'selected' : '' ?>>
              <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($valeurs['remarques']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
<?php require __DIR__ . '/inc/footer.php'; ?>
