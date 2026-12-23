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

<form action="<?= url('/prets/nouveau') ?>" method="post">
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
