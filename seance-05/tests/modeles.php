<?php
// Utilisation d'une base de données SQLite temporaire isolée
$tempDb = sys_get_temp_dir() . '/test_pret_' . uniqid() . '.sqlite';
define('DB_FILE', $tempDb);

require_once __DIR__ . '/../config/config.php';
require_once RACINE . '/vendor/autoload.php';
require_once RACINE . '/app/helpers.php';

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

// Initialisation du schéma
$pdo = Database::connexion();
$schema = file_get_contents(RACINE . '/schema.sql');
$pdo->exec($schema);

// 1. Nettoyage des données pour repartir d'une base propre avant le test
$pdo->exec("DELETE FROM prets; DELETE FROM equipements;");

// 2. Insertion du jeu de données de test
$pdo->exec("INSERT INTO equipements (id, reference, designation, etat) VALUES
    (1, 'VP-001', 'Vidéoprojecteur Epson', 'Disponible'),
    (2, 'MAC-002', 'MacBook Pro 14', 'Disponible'),
    (3, 'CAM-001', 'Caméra Sony 4K', 'Prêté'),
    (4, 'MIC-001', 'Micro HF Sennheiser', 'En panne');
");

$nbErreurs = 0;

function verifier(bool $condition, string $message): void
{
    global $nbErreurs;
    if ($condition) {
        echo "[OK] " . $message . "\n";
    } else {
        echo "[ÉCHEC] " . $message . "\n";
        $nbErreurs++;
    }
}

echo "=== DÉBUT DES TESTS DES MODÈLES ===\n\n";

// 1. Equipement::tous() sans recherche
$tous = Equipement::tous();
verifier(count($tous) === 4, "Equipement::tous() renvoie les 4 équipements");

// 2. Equipement::tous() avec recherche
$recherche = Equipement::tous('MacBook');
verifier(count($recherche) === 1 && $recherche[0]['reference'] === 'MAC-002', "Equipement::tous('MacBook') filtre correctement");

// 3. Equipement::trouver() existant
$eq1 = Equipement::trouver(1);
verifier($eq1 !== false && $eq1['reference'] === 'VP-001', "Equipement::trouver(1) renvoie l'équipement");

// 4. Equipement::trouver() inexistant
$eq999 = Equipement::trouver(999);
verifier($eq999 === false, "Equipement::trouver(999) renvoie false pour un ID inexistant");

// 5. Equipement::disponibles()
$dispos = Equipement::disponibles();
verifier(count($dispos) === 2, "Equipement::disponibles() renvoie 2 équipements");

// 6. Pret::valider() (cas valide et invalide)
$erreursValides = Pret::valider([
    'emprunteur' => 'Jean Dupont',
    'email' => 'jean@example.com',
    'equipement_id' => 1,
    'date_sortie' => '2026-12-28',
    'date_retour_prevue' => '2027-01-05'
]);
verifier(empty($erreursValides), "Pret::valider() accepte les données valides");

$erreursInvalides = Pret::valider([
    'emprunteur' => '',
    'email' => 'email-invalide',
    'equipement_id' => 3, // Déjà prêté
    'date_sortie' => '',
    'date_retour_prevue' => ''
]);
verifier(count($erreursInvalides) >= 3, "Pret::valider() détecte les erreurs de validation");

// 7. Pret::enregistrer() et modification d'état
Pret::enregistrer([
    'equipement_id' => 1,
    'emprunteur' => 'Alice Martin',
    'email' => 'alice@example.com',
    'date_sortie' => '2026-12-28',
    'date_retour_prevue' => '2027-01-05',
    'remarques' => 'Prêt de test'
]);
$eq1Apres = Equipement::trouver(1);
verifier($eq1Apres['etat'] === 'Prêté', "Pret::enregistrer() passe l'équipement à 'Prêté'");

// 8. Pret::rendre() et retour à 'Disponible'
Pret::rendre(1);
$eq1Rendu = Equipement::trouver(1);
verifier($eq1Rendu['etat'] === 'Disponible', "Pret::rendre() réinitialise l'état à 'Disponible'");

// Nettoyage de la base temporaire
if (file_exists($tempDb)) {
    unlink($tempDb);
}

echo "\n=== FIN DES TESTS ===\n";
if ($nbErreurs > 0) {
    echo "Résultat : $nbErreurs échec(s) !\n";
    exit(1);
} else {
    echo "Résultat : Tous les tests ont réussi avec succès !\n";
    exit(0);
}
