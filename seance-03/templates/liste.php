<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
  <h1 class="h2 mb-0">Équipements</h1>
  <a class="btn btn-primary" href="<?= url('/prets/nouveau') ?>">Créer un prêt</a>
</div>
<form method="get" action="<?= url('/equipements') ?>" class="input-group mb-3">
  <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation">
  <button class="btn btn-outline-primary" type="submit">Rechercher</button>
</form>
<div class="table-responsive">
  <table class="table table-striped table-hover align-middle">
    <thead class="table-light">
      <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php if (empty($equipements)): ?>
        <tr><td colspan="4" class="text-center">Aucun équipement</td></tr>
      <?php else: ?>
        <?php foreach ($equipements as $eq): ?>
          <tr>
            <th><?= e($eq['reference']) ?></th>
            <td><?= e($eq['designation']) ?></td>
            <td><span class="badge text-bg-<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>