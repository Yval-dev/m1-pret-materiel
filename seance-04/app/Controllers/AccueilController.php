<?php
namespace App\Controllers;

use App\Core\Controller;

class AccueilController extends Controller
{
    public function index(): void
    {
        $this->render('accueil', [
            'title' => 'Accueil | Prêt de matériel',
            'page'  => 'home'
        ]);
    }

    public function erreur404(): void
    {
        $this->render('erreur', [
            'title'   => 'Erreur 404',
            'message' => 'Page introuvable.'
        ]);
    }

    public function erreur405(): void
    {
        $this->render('erreur', [
            'title'   => 'Erreur 405',
            'message' => 'Méthode non autorisée.'
        ]);
    }
}
