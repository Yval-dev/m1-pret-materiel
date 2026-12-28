<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function index(): void
    {
        $recherche = trim($_GET['q'] ?? '');
        $equipements = Equipement::tous($recherche);

        $this->render('liste', [
            'title'       => 'Équipements | Prêt de matériel',
            'page'        => 'liste',
            'equipements' => $equipements,
            'recherche'   => $recherche
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            http_response_code(404);
            $this->render('erreur', [
                'title'   => 'Erreur 404',
                'message' => 'Équipement introuvable.'
            ]);
            return;
        }

        $prets = Pret::deEquipement($id);

        $this->render('detail', [
            'title'      => 'Détail ' . $equipement['reference'],
            'page'       => 'liste',
            'equipement' => $equipement,
            'prets'      => $prets
        ]);
    }
}
