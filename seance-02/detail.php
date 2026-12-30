<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipement = false;
$prets = [];

// 1. Identifiant reçu dans l'URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id) {
    $req = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $req->execute([$id]);
    $equipement = $req->fetch();
}

// 2. Équipement trouvé : on charge son historique, sinon 404
if ($equipement) {
    $req = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $req->execute([$id]);
    $prets = $req->fetchAll();
} else {
    http_response_code(404);
}

function dateFr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

$titre = $equipement
    ? $equipement['reference'] . ' · ' . $equipement['designation']
    : 'Équipement introuvable';
?>
<?php
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <p class="mb-3"><a href="liste.php">← Retour à la liste</a></p>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger" role="alert">Équipement introuvable.</div>
    <?php else: ?>
      <?php
      $couleur = match ($equipement['etat']) {
          'Disponible' => 'success',
          'Prêté'      => 'warning',
          'En panne'   => 'danger',
          default      => 'secondary',
      };
      ?>
      <section class="card mb-4" aria-labelledby="titre-equipement">
        <div class="card-body">
          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2">
            <h1 class="h2 card-title" id="titre-equipement"><?= e($titre) ?></h1>
            <span class="badge text-bg-<?= $couleur ?>"><?= e($equipement['etat']) ?></span>
          </div>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a class="btn btn-primary" href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>">Emprunter</a>
          <?php endif; ?>
        </div>
      </section>

      <section aria-labelledby="titre-historique">
        <h2 class="h3 mb-3" id="titre-historique">Historique des prêts</h2>
        <?php if (empty($prets)): ?>
          <p class="text-body-secondary">Aucun prêt enregistré.</p>
        <?php else: ?>
          <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
              <li class="list-group-item">
                <?= e($pret['emprunteur']) ?> ·
                <?= e(dateFr($pret['date_sortie'])) ?> → <?= e(dateFr($pret['date_retour_prevue'])) ?>
                <?php if (!empty($pret['date_retour_effective'])): ?>
                  · rendu le <?= e(dateFr($pret['date_retour_effective'])) ?>
                <?php endif; ?>
                <?php if (empty($pret['date_retour_effective'])): ?>
                  <form method="post" action="retour.php" class="mt-2">
                      <input type="hidden" name="pret_id" value="<?= (int) $pret['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-success">Enregistrer le retour</button>
                     </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  <?php require __DIR__ . '/inc/footer.php'; ?>