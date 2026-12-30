<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

// Valeurs du formulaire (équipement présélectionné via l'URL)
$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => (string) (int) ($_GET['equipement'] ?? 0),
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($valeurs as $champ => $v) {
        $saisie = $_POST[$champ] ?? '';
        $valeurs[$champ] = is_string($saisie) ? trim($saisie) : '';
    }

    // Validation
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $sortieOk = dateValide($valeurs['date_sortie']);
    $retourOk = dateValide($valeurs['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévu est obligatoire.';
    }
    if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas précéder la sortie.';
    }

    $req = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $req->execute([(int) $valeurs['equipement']]);
    if ((int) $req->fetchColumn() === 0) {
        $erreurs[] = "Choisissez un équipement disponible.";
    }

    // Enregistrement en une seule transaction
    if (empty($erreurs)) {
        $pdo->beginTransaction();
        try {
            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $maj->execute([(int) $valeurs['equipement']]);

            if ($maj->rowCount() !== 1) {
                throw new RuntimeException('Équipement indisponible');
            }

            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $ajout->execute([
                (int) $valeurs['equipement'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'],
            ]);

            $pdo->commit();
            header('Location: detail.php?id=' . (int) $valeurs['equipement']);
            exit;
        } catch (Exception $ex) {
            $pdo->rollBack();
            error_log($ex->getMessage());
            $erreurs[] = "Le prêt n'a pas pu être enregistré.";
        }
    }
}

// Liste des équipements disponibles
$disponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();
?>
<?php
$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h1 class="h2 mb-4">Nouveau prêt</h1>

        <?php if (!empty($erreurs)): ?>
          <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
              <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form action="formulaire.php" method="post">
          <div class="mb-3">
            <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
            <input class="form-control" type="text" id="emprunteur" name="emprunteur" autocomplete="name" value="<?= e($valeurs['emprunteur']) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">E-mail</label>
            <input class="form-control" type="email" id="email" name="email" autocomplete="email" value="<?= e($valeurs['email']) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="equipement">Équipement</label>
            <select class="form-select" id="equipement" name="equipement" required>
              <option value="">Choisir un équipement</option>
              <?php foreach ($disponibles as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === (int) $valeurs['equipement'] ? 'selected' : '' ?>>
                  <?= e($eq['designation']) ?> (<?= e($eq['reference']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label" for="date_sortie">Date de sortie</label>
              <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="date_retour">Retour prévu</label>
              <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label" for="remarques">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
          </div>

          <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
        </form>
      </div>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>