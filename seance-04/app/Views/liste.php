<h2>Équipements</h2>

<form method="get" action="<?= url('/equipements') ?>" class="row g-2 align-items-end mb-3">
  <div class="col-md-6">
    <label for="q" class="form-label">Désignation</label>
    <input type="search" id="q" name="q" class="form-control" value="<?= e($q) ?>">
  </div>
  <div class="col-md-4">
    <label for="etat" class="form-label">État</label>
    <select id="etat" name="etat" class="form-select">
      <option value="">Tous les états</option>
      <?php foreach (array_keys(ETATS) as $nomEtat): ?>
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
            <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
