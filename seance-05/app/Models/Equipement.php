<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        if (!empty($recherche)) {
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference ASC');
            $stmt->execute([':q' => '%' . $recherche . '%']);
            return $stmt->fetchAll();
        }

        $stmt = Database::connexion()->query('SELECT * FROM equipements ORDER BY reference ASC');
        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference ASC");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare("SELECT COUNT(*) FROM equipements WHERE id = :id AND etat = 'Disponible'");
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    public static function decompte(): array
    {
        $stmt = Database::connexion()->query("SELECT etat, COUNT(*) as nb FROM equipements GROUP BY etat");
        return $stmt->fetchAll();
    }
}
