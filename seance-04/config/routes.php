<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

return [
    ['GET',  '#^/$#',                     AccueilController::class,    'index'],
    ['GET',  '#^/equipements$#',          EquipementController::class, 'index'],
    ['GET',  '#^/equipements/(\d+)$#',    EquipementController::class, 'detail'],
    ['GET',  '#^/prets/nouveau$#',        PretController::class,       'nouveau'],
    ['POST', '#^/prets/nouveau$#',        PretController::class,       'enregistrer'],
    ['POST', '#^/equipements/(\d+)/retour$#', PretController::class,   'rendre'],
];
