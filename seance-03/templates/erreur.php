<section class="alert alert-danger" role="alert">
  <h1 class="h4">Erreur <?= (int) $code ?></h1>
  <p class="mb-0"><?= e($message) ?></p>
</section>
<a class="btn btn-primary" href="<?= url('/') ?>">Retour à l'accueil</a>