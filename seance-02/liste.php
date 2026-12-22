<?php
require_once __DIR__ . '/inc/db.php';

$pdo = connecter();
$stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference ASC');
$equipements = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="index.php">Prêt de matériel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link active" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>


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

  <footer class="text-center text-muted py-4 border-top mt-5">
    <div class="container">
      <p class="mb-0">© 2026 ITUniversity</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
