<a href="<?= url('/equipements') ?>">← Retour à la liste</a>

<div class="card mt-3">
  <div class="card-body">
    <h2 class="card-title h4">
      <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
      <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </h2>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
    <?php endif; ?>
  </div>
</div>

<h3 class="h5 mt-4">Historique des prêts</h3>
<ul class="list-group">
  <?php if (empty($prets)): ?>
    <li class="list-group-item">Aucun prêt pour cet équipement</li>
  <?php else: ?>
    <?php foreach ($prets as $pret): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <span>
          <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> →
          <?php if ($pret['date_retour_effective'] !== null): ?>
            rendu le <?= e($pret['date_retour_effective']) ?>
          <?php else: ?>
            retour prévu le <?= e($pret['date_retour_prevue']) ?> (en cours)
          <?php endif; ?>
        </span>
        <?php if ($pret['date_retour_effective'] === null): ?>
          <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>">
            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
          </form>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  <?php endif; ?>
</ul>
