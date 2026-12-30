<section class="p-4 p-md-5 bg-body-tertiary rounded-3">
  <h1 class="display-5 fw-semibold"><?= e(NOM_APPLICATION) ?></h1>
  <p class="col-md-8 fs-5">Consultez les équipements disponibles et demandez un prêt pour votre matériel.</p>
  <a class="btn btn-primary btn-lg" href="<?= url('/equipements') ?>">Consulter les équipements</a>
  <a class="btn btn-outline-secondary btn-lg ms-sm-2 mt-2" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
</section>