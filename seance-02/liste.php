<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
$req = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$req->execute(["%$q%"]);
$equipements = $req->fetchAll();
?>
<?php
$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
      <h1 class="h2 mb-0">Équipements</h1>
      <a class="btn btn-primary" href="formulaire.html">Créer un prêt</a>
    </div>

    <form method="get" action="liste.php" class="input-group mb-3">
  <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher une désignation" aria-label="Désignation">
  <button class="btn btn-outline-primary" type="submit">Rechercher</button>
</form>
<p><code><?= e($sql) ?></code></p> <!-- temporaire, pour le journal -->
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <caption class="visually-hidden">Liste des équipements et leur disponibilité</caption>
        <thead class="table-light">
          <tr>
            <th scope="col">Référence</th>
            <th scope="col">Désignation</th>
            <th scope="col">État</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($equipements)): ?>
            <tr>
              <td colspan="4" class="text-center">Aucun équipement</td>
            </tr>
          <?php else: ?>
            <?php foreach ($equipements as $eq): ?>
              <?php
              $couleur = match ($eq['etat']) {
                  'Disponible' => 'success',
                  'Prêté'      => 'warning',
                  'En panne'   => 'danger',
                  default      => 'secondary',
              };
              ?>
              <tr>
                <th scope="row"><?= e($eq['reference']) ?></th>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge text-bg-<?= $couleur ?>"><?= e($eq['etat']) ?></span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>