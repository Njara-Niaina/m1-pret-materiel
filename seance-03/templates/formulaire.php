<div class="row justify-content-center">
  <div class="col-lg-8">
    <h1 class="h2 mb-4">Nouveau prêt</h1>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form action="<?= url('/prets/nouveau') ?>" method="post">
      <div class="mb-3">
        <label class="form-label" for="emprunteur">Nom de l’emprunteur</label>
        <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">E-mail</label>
        <input class="form-control" type="email" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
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
