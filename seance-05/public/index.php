<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

// Configurer le dossier des vues pour Flight
Flight::set('flight.views.path', TEMPLATE_PATH);

// Charger la table de routage
require RACINE . '/config/routes.php';

// Démarrer l'application Flight
Flight::start();
