<?php
namespace App\Controllers;

use Flight;

class AccueilController
{
    public function index(): void
    {
        Flight::render('accueil', [
            'title' => 'Accueil | Prêt de matériel',
            'page'  => 'home'
        ], 'content');
        Flight::render('layout');
    }

    public function erreur404(): void
    {
        Flight::render('erreur', [
            'title'   => 'Erreur 404',
            'message' => 'Page introuvable.'
        ], 'content');
        Flight::render('layout');
    }
}
