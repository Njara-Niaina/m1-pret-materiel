<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigationPrincipale">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigationPrincipale">
          <?php $cheminActif = chemin_courant(); ?>
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <a class="nav-link <?= str_starts_with($cheminActif, '/equipements') ? 'active' : '' ?>"
                 href="<?= url('/equipements') ?>">Équipements</a>
            </li>
            <li class="nav-item">
              <a class="nav-link <?= $cheminActif === '/prets/nouveau' ? 'active' : '' ?>"
                 href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <main class="container py-4">
    <?= $contenu ?>
  </main>
  <footer class="border-top py-3 mt-4">
    <p class="container text-center text-body-secondary small mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>