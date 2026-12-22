<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Prêt de matériel') ?></title>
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
          <li class="nav-item"><a class="nav-link <?= ($page ?? '') === 'home' ? 'active' : '' ?>" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link <?= ($page ?? '') === 'liste' ? 'active' : '' ?>" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link <?= ($page ?? '') === 'formulaire' ? 'active' : '' ?>" href="formulaire.php">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>
