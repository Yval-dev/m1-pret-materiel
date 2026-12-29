<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Exception;
use Flight;

class PretController
{
    public function nouveau(): void
    {
        $equipementsDispos = Equipement::disponibles();
        $equipement_id_get = (int) (Flight::request()->query['equipement_id'] ?? 0);

        Flight::render('formulaire', [
            'title'             => 'Nouveau prêt',
            'page'              => 'formulaire',
            'equipementsDispos' => $equipementsDispos,
            'equipement_id_get' => $equipement_id_get,
            'erreurs'           => []
        ], 'content');
        Flight::render('layout');
    }

    public function enregistrer(): void
    {
        $valeurs = Flight::request()->data->getData();
        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipementsDispos = Equipement::disponibles();
            Flight::render('formulaire', [
                'title'             => 'Nouveau prêt',
                'page'              => 'formulaire',
                'equipementsDispos' => $equipementsDispos,
                'equipement_id_get' => (int) ($valeurs['equipement_id'] ?? 0),
                'erreurs'           => $erreurs
            ], 'content');
            Flight::render('layout');
            return;
        }

        try {
            Pret::enregistrer($valeurs);
            Flight::redirect('/equipements/' . (int) $valeurs['equipement_id']);
        } catch (Exception $e) {
            $equipementsDispos = Equipement::disponibles();
            Flight::render('formulaire', [
                'title'             => 'Nouveau prêt',
                'page'              => 'formulaire',
                'equipementsDispos' => $equipementsDispos,
                'equipement_id_get' => (int) ($valeurs['equipement_id'] ?? 0),
                'erreurs'           => ["Erreur lors de l'enregistrement : " . $e->getMessage()]
            ], 'content');
            Flight::render('layout');
        }
    }

    public function rendre(string $id): void
    {
        $idInt = (int) $id;
        try {
            Pret::rendre($idInt);
        } catch (Exception $e) {
            // Ignorer l'erreur et rediriger
        }
        Flight::redirect('/equipements/' . $idInt);
    }
}
