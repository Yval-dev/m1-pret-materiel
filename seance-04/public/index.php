<?php
require_once __DIR__ . '/../config/config.php';
require_once RACINE . '/app/autoload.php';
require_once RACINE . '/app/helpers.php';

use App\Core\Request;
use App\Core\Router;

$request = new Request();
$router = new Router();
$router->traiter($request);
