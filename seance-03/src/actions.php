<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

function action_accueil(): void
{
    render('accueil', ['title' => 'Accueil | Prêt de matériel', 'page' => 'home']);
}

function action_liste(): void
{
    $pdo = connecter();
    $stmt = $pdo->query('SELECT * FROM equipements ORDER BY reference ASC');
    $equipements = $stmt->fetchAll();

    render('liste', [
        'title' => 'Équipements | Prêt de matériel',
        'page' => 'liste',
        'equipements' => $equipements
    ]);
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        http_response_code(404);
        render('erreur', ['title' => 'Erreur 404', 'message' => 'Équipement introuvable.']);
        return;
    }

    $stmtPrets = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmtPrets->execute([$id]);
    $prets = $stmtPrets->fetchAll();

    render('detail', [
        'title' => 'Détail ' . $equipement['reference'],
        'page' => 'liste',
        'equipement' => $equipement,
        'prets' => $prets
    ]);
}

function action_formulaire(): void
{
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

        if (empty($emprunteur)) $erreurs[] = "Le nom est obligatoire.";
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "E-mail invalide.";
        if (!$equipement_id) $erreurs[] = "Sélectionnez un équipement.";
        if (empty($date_sortie)) $erreurs[] = "La date de sortie est obligatoire.";
        if (empty($date_retour_prevue)) $erreurs[] = "La date de retour prévue est obligatoire.";

        if (empty($erreurs)) {
            try {
                $pdo->beginTransaction();
                $stmtCheck = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
                $stmtCheck->execute([$equipement_id]);
                if ($stmtCheck->fetchColumn() !== 'Disponible') {
                    $pdo->rollBack();
                    $erreurs[] = "Équipement non disponible.";
                } else {
                    $stmtInsert = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
                    $stmtInsert->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $remarques ?: null]);

                    $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
                    $stmtUpdate->execute([$equipement_id]);

                    $pdo->commit();
                    header('Location: /equipements/' . $equipement_id);
                    exit;
                }
            } catch (Exception $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $erreurs[] = "Erreur : " . $e->getMessage();
            }
        }
    }

    $stmtDispos = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference ASC");
    $equipementsDispos = $stmtDispos->fetchAll();

    render('formulaire', [
        'title' => 'Nouveau prêt',
        'page' => 'formulaire',
        'equipementsDispos' => $equipementsDispos,
        'equipement_id_get' => $equipement_id_get,
        'erreurs' => $erreurs
    ]);
}
