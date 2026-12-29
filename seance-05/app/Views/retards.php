<h2>Prêts en retard</h2>

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead>
      <tr>
        <th>Référence</th><th>Désignation</th><th>Emprunteur</th><th>Retour prévu</th><th>Retard</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($prets)): ?>
        <tr>
          <td colspan="6">Aucun prêt en retard</td>
        </tr>
      <?php else: ?>
        <?php foreach ($prets as $pret): ?>
          <tr>
            <td><?= e($pret['reference']) ?></td>
            <td><?= e($pret['designation']) ?></td>
            <td><?= e($pret['emprunteur']) ?><br><a href="mailto:<?= e($pret['email']) ?>"><?= e($pret['email']) ?></a></td>
            <td><?= e(date('d/m/Y', strtotime($pret['date_retour_prevue']))) ?></td>
            <td><span class="badge text-bg-danger"><?= (int) $pret['jours_retard'] ?> jour<?= $pret['jours_retard'] > 1 ? 's' : '' ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>
