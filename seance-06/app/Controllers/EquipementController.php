<?php
namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class EquipementController
{
    public function index(): void
    {
        $recherche = trim(Flight::request()->query['q'] ?? '');
        $equipements = Equipement::tous($recherche);

        Flight::render('liste', [
            'title'       => 'Équipements | Prêt de matériel',
            'page'        => 'liste',
            'equipements' => $equipements,
            'recherche'   => $recherche
        ], 'content');
        Flight::render('layout');
    }

    public function detail(string $id): void
    {
        $idInt = (int) $id;
        $equipement = Equipement::trouver($idInt);

        if (!$equipement) {
            Flight::notFound();
            return;
        }

        $prets = Pret::deEquipement($idInt);

        Flight::render('detail', [
            'title'      => 'Détail ' . $equipement['reference'],
            'page'       => 'liste',
            'equipement' => $equipement,
            'prets'      => $prets
        ], 'content');
        Flight::render('layout');
    }
}
