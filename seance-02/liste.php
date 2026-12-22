<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();
$stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference ASC');
$equipements = $stmt->fetchAll();
$title = "Équipements | Prêt de matériel";
$page = "liste";
require_once __DIR__ . '/inc/header.php';
?>


  <main class="container my-4">
    <h2 class="mb-4">Liste des équipements</h2>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $item): ?>
            <tr>
              <td><?= e($item['reference']) ?></td>
              <td><?= e($item['designation']) ?></td>
              <td>
                <?php if ($item['etat'] === 'Disponible'): ?>
                  <span class="badge bg-success">Disponible</span>
                <?php elseif ($item['etat'] === 'Prêté'): ?>
                  <span class="badge bg-warning text-dark">Prêté</span>
                <?php else: ?>
                  <span class="badge bg-danger">En panne</span>
                <?php endif; ?>
              </td>
              <td>
                <a href="detail.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-primary">Voir</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>

  <?php require_once __DIR__ . '/inc/footer.php'; ?>
