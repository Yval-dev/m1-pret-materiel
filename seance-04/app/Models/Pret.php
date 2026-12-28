<?php
namespace App\Models;

use App\Core\Database;
use Exception;

class Pret
{
    public static function deEquipement(int $equipement_id): array
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC');
        $stmt->execute([':id' => $equipement_id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $emprunteur         = trim($valeurs['emprunteur'] ?? '');
        $email              = trim($valeurs['email'] ?? '');
        $equipement_id      = (int) ($valeurs['equipement_id'] ?? 0);
        $date_sortie        = trim($valeurs['date_sortie'] ?? '');
        $date_retour_prevue = trim($valeurs['date_retour_prevue'] ?? '');

        if (empty($emprunteur)) {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Veuillez fournir une adresse e-mail valide.";
        }
        if (!$equipement_id || !Equipement::estDisponible($equipement_id)) {
            $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
        }
        if (empty($date_sortie)) {
            $erreurs[] = "La date de sortie est obligatoire.";
        }
        if (empty($date_retour_prevue)) {
            $erreurs[] = "La date de retour prévue est obligatoire.";
        }
        if (!empty($date_sortie) && !empty($date_retour_prevue) && $date_retour_prevue < $date_sortie) {
            $erreurs[] = "La date de retour prévue ne peut pas être antérieure à la date de sortie.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmtInsert = $pdo->prepare('
                INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                VALUES (?, ?, ?, ?, ?, ?)
            ');
            $stmtInsert->execute([
                (int) $valeurs['equipement_id'],
                trim($valeurs['emprunteur']),
                trim($valeurs['email']),
                trim($valeurs['date_sortie']),
                trim($valeurs['date_retour_prevue']),
                trim($valeurs['remarques'] ?? '') ?: null
            ]);

            $stmtUpdate = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $stmtUpdate->execute([(int) $valeurs['equipement_id']]);

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function rendre(int $id): void
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $dateAujourdhui = date('Y-m-d');
            $stmtPret = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE equipement_id = ? AND date_retour_effective IS NULL');
            $stmtPret->execute([$dateAujourdhui, $id]);

            $stmtEq = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $stmtEq->execute([$id]);

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
