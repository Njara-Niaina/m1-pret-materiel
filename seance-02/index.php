<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="Navigation principale">
      <div class="container">
        <a class="navbar-brand" href="index.html">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navigationPrincipale" aria-controls="navigationPrincipale" aria-expanded="false" aria-label="Afficher ou masquer la navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navigationPrincipale">
          <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="liste.html">Équipements</a></li>
            <li class="nav-item"><a class="nav-link" href="formulaire.html">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container py-5">
    <section class="p-4 p-md-5 bg-body-tertiary rounded-3">
      <h1 class="display-5 fw-semibold">Prêt de matériel</h1>
      <p class="col-md-8 fs-5">Consultez les équipements disponibles et demandez un prêt pour votre matériel.</p>
      <a class="btn btn-primary btn-lg" href="liste.html">Consulter les équipements</a>
      <a class="btn btn-outline-secondary btn-lg ms-sm-2 mt-2 mt-sm-0" href="formulaire.html">Nouveau prêt</a>
    </section>
  </main>

  <footer class="border-top py-3">
    <p class="container text-center text-body-secondary small mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>