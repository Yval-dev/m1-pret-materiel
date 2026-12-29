<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'index']);
Flight::route('GET /equipements/@id:+', [EquipementController::class, 'detail']);
Flight::route('GET /prets/nouveau', [PretController::class, 'nouveau']);
Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
Flight::route('POST /equipements/@id:+/retour', [PretController::class, 'rendre']);

Flight::map('notFound', function () {
    (new AccueilController())->erreur404();
});
