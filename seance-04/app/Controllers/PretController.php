<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use Exception;

class PretController extends Controller
{
    public function nouveau(): void
    {
        $equipementsDispos = Equipement::disponibles();
        $equipement_id_get = filter_input(INPUT_GET, 'equipement_id', FILTER_VALIDATE_INT);

        $this->render('formulaire', [
            'title'             => 'Nouveau prêt',
            'page'              => 'formulaire',
            'equipementsDispos' => $equipementsDispos,
            'equipement_id_get' => $equipement_id_get,
            'erreurs'           => []
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = $_POST;
        $erreurs = Pret::valider($valeurs);

        if (!empty($erreurs)) {
            $equipementsDispos = Equipement::disponibles();
            $this->render('formulaire', [
                'title'             => 'Nouveau prêt',
                'page'              => 'formulaire',
                'equipementsDispos' => $equipementsDispos,
                'equipement_id_get' => (int) ($valeurs['equipement_id'] ?? 0),
                'erreurs'           => $erreurs
            ]);
            return;
        }

        try {
            Pret::enregistrer($valeurs);
            $this->redirect('/equipements/' . (int) $valeurs['equipement_id']);
        } catch (Exception $e) {
            $equipementsDispos = Equipement::disponibles();
            $this->render('formulaire', [
                'title'             => 'Nouveau prêt',
                'page'              => 'formulaire',
                'equipementsDispos' => $equipementsDispos,
                'equipement_id_get' => (int) ($valeurs['equipement_id'] ?? 0),
                'erreurs'           => ["Erreur lors de l'enregistrement : " . $e->getMessage()]
            ]);
        }
    }

    public function rendre(int $id): void
    {
        try {
            Pret::rendre($id);
            $this->redirect('/equipements/' . $id);
        } catch (Exception $e) {
            $this->redirect('/equipements/' . $id);
        }
    }
}
