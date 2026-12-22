<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: liste.php');
    exit;
}


$stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$stmt->execute([$id]);
$equipement = $stmt->fetch();

if (!$equipement) {
    die('Équipement introuvable.');
}

$stmtPrets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
$stmtPrets->execute([$id]);
$prets = $stmtPrets->fetchAll();
$title = "Équipements | Prêt de matériel";
$page = "liste";
require_once __DIR__ . '/inc/header.php';
?>

  <main class="container my-4" style="max-width: 800px;">
    <a href="liste.php" class="btn btn-outline-secondary mb-3">← Retour à la liste</a>

    <div class="card mb-4 shadow-sm">
      <div class="card-header d-flex justify-content-between align-items-center bg-light">
        <h3 class="h5 mb-0"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h3>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <span class="badge bg-success">Disponible</span>
        <?php elseif ($equipement['etat'] === 'Prêté'): ?>
          <span class="badge bg-warning text-dark">Prêté</span>
        <?php else: ?>
          <span class="badge bg-danger">En panne</span>
        <?php endif; ?>
      </div>
      <div class="card-body">
        <?php if ($equipement['etat'] === 'Disponible'): ?>
          <a href="formulaire.php?equipement_id=<?= (int)$equipement['id'] ?>" class="btn btn-primary">Emprunter cet équipement</a>
        <?php else: ?>
          <button class="btn btn-secondary" disabled>Équipement non disponible</button>
        <?php endif; ?>
      </div>
    </div>

    <h4 class="h5 mb-3">Historique des prêts</h4>
    <?php if (empty($prets)): ?>
      <p class="text-muted">Aucun prêt enregistré</p>
    <?php else: ?>
      <ul class="list-group shadow-sm">
        <?php foreach ($prets as $p): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <strong><?= e($p['emprunteur']) ?></strong> (<?= e($p['email']) ?>)
              <?php if (!empty($p['remarques'])): ?>
                <br><small class="text-muted">Remarque : <?= e($p['remarques']) ?></small>
              <?php endif; ?>
            </div>
            <span class="text-muted small">
              <?= e($p['date_sortie']) ?> → <?= e($p['date_retour_prevue']) ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>

<?php require_once __DIR__ . '/inc/footer.php'; ?>
