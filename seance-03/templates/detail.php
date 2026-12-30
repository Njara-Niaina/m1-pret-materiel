<p class="mb-3"><a href="<?= url('/equipements') ?>">← Retour à la liste</a></p>
<?php if (!empty($message)): ?>
  <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<section class="card mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start gap-2">
      <h1 class="h2 card-title"><?= e($equipement['reference'] . ' · ' . $equipement['designation']) ?></h1>
      <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </div>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a class="btn btn-primary" href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>">Emprunter</a>
    <?php endif; ?>
  </div>
</section>
<section>
  <h2 class="h3 mb-3">Historique des prêts</h2>
  <?php if (empty($prets)): ?>
    <p class="text-body-secondary">Aucun prêt enregistré.</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($prets as $pret): ?>
        <li class="list-group-item">
          <?= e($pret['emprunteur']) ?> ·
          <?= e(date_fr($pret['date_sortie'])) ?> →
          <?= e(date_fr($pret['date_retour_prevue'])) ?>
          <?php if (!empty($pret['date_retour_effective'])): ?>
            · rendu le <?= e(date_fr($pret['date_retour_effective'])) ?>
          <?php endif; ?>
          <?php if (empty($pret['date_retour_effective'])): ?>
            <form method="post" action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" class="mt-2">
              <button type="submit" class="btn btn-sm btn-success">Enregistrer le retour</button>
            </form>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>
