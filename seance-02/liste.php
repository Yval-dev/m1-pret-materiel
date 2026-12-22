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
  <!-- En-tête de la page -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="index.html">Prêt de matériel</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.html">Accueil</a></li>
          <li class="nav-item"><a class="nav-link active" href="liste.html">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.html">Nouveau prêt</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Contenu principal -->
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
          <tr>
            <td>VP-001</td>
            <td>Vidéoprojecteur</td>
            <td><span class="badge bg-success">Disponible</span></td>
            <td><a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>PC-002</td>
            <td>Ordinateur Portable</td>
            <td><span class="badge bg-warning text-dark">Prêté</span></td>
            <td><a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>AP-003</td>
            <td>Appareil Photo Reflex</td>
            <td><span class="badge bg-danger">En panne</span></td>
            <td><a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
          <tr>
            <td>TAB-004</td>
            <td>Tablette Graphique</td>
            <td><span class="badge bg-success">Disponible</span></td>
            <td><a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Pied de page -->
  <footer class="text-center text-muted py-4 border-top mt-5">
    <div class="container">
<p>© 2026 ITUniversity</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
