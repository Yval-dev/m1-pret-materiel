<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';
require RACINE . '/app/helpers.php';

// Configurer le dossier des vues pour Flight
Flight::set('flight.views.path', TEMPLATE_PATH);
Flight::view()->path = TEMPLATE_PATH;

require RACINE . '/config/routes.php';

Flight::start();
