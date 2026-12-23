<div style="max-width: 700px;" class="mx-auto">
  <h2 class="mb-4">Nouveau prêt</h2>

  <?php if (!empty($erreurs)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($erreurs as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="/nouveau-pret" method="post" class="card p-4 shadow-sm">
    <div class="mb-3">
      <label for="emprunteur" class="form-label">Nom de l'emprunteur *</label>
      <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($_POST['emprunteur'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail *</label>
      <input type="email" class="form-control" id="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
    </div>

    <div class="mb-3">
      <label for="equipement_id" class="form-label">Équipement disponible *</label>
      <select class="form-select" id="equipement_id" name="equipement_id" required>
        <option value="">-- Choisir un équipement --</option>
        <?php foreach ($equipementsDispos as $eq): ?>
          <option value="<?= (int)$eq['id'] ?>" <?= ($equipement_id_get == $eq['id'] || ($_POST['equipement_id'] ?? '') == $eq['id']) ? 'selected' : '' ?>>
            <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row mb-3">
      <div class="col-md-6 mb-3 mb-md-0">
        <label for="date_sortie" class="form-label">Date de sortie *</label>
        <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($_POST['date_sortie'] ?? date('Y-m-d')) ?>" required>
      </div>
      <div class="col-md-6">
        <label for="date_retour_prevue" class="form-label">Retour prévu *</label>
        <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" value="<?= e($_POST['date_retour_prevue'] ?? '') ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="remarques" class="form-label">Remarques</label>
      <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($_POST['remarques'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
  </form>
</div>
