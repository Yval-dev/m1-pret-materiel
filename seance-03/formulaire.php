<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

$equipement_id_get = filter_input(INPUT_GET, 'equipement_id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur         = trim($_POST['emprunteur'] ?? '');
    $email              = trim($_POST['email'] ?? '');
    $equipement_id      = filter_input(INPUT_POST, 'equipement_id', FILTER_VALIDATE_INT);
    $date_sortie        = trim($_POST['date_sortie'] ?? '');
    $date_retour_prevue = trim($_POST['date_retour_prevue'] ?? '');
    $remarques          = trim($_POST['remarques'] ?? '');

    if (empty($emprunteur)) {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Veuillez fournir une adresse e-mail valide.";
    }
    if (!$equipement_id) {
        $erreurs[] = "Veuillez sélectionner un équipement valide.";
    }
    if (empty($date_sortie)) {
        $erreurs[] = "La date de sortie est obligatoire.";
    }
    if (empty($date_retour_prevue)) {
        $erreurs[] = "La date de retour prévue est obligatoire.";
    }

    if (empty($erreurs)) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
            $stmt->execute([$equipement_id]);
            $etat = $stmt->fetchColumn();

            if ($etat !== 'Disponible') {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est pas disponible pour un prêt.";
            } else {
                $stmtInsert = $pdo->prepare('
                    INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                    VALUES (?, ?, ?, ?, ?, ?)
                ');
                $stmtInsert->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $remarques ?: null]);
                $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                $stmtUpdate->execute([$equipement_id]);

                $pdo->commit();
                header('Location: detail.php?id=' . $equipement_id);
                exit;
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Erreur lors de l'enregistrement : " . $e->getMessage();
        }
    }
}

$stmtSelect = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference ASC");
$equipementsDispos = $stmtSelect->fetchAll();
$title = "Équipements | Prêt de matériel";
$page = "liste";
require_once __DIR__ . '/inc/header.php';
?>

  <main class="container my-4" style="max-width: 700px;">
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

    <form action="formulaire.php" method="post" class="card p-4 shadow-sm">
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
  </main>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
