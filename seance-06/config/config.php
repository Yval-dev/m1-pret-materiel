<?php
define('RACINE', dirname(__DIR__));
define('TEMPLATE_PATH', RACINE . '/app/Views');
Flight::set('flight.views.path', TEMPLATE_PATH);
$dbFileEnv = getenv('DB_FILE');
if ($dbFileEnv) {
    $dbFile = (strpos($dbFileEnv, '/') === 0) ? $dbFileEnv : RACINE . '/' . ltrim($dbFileEnv, '/');
} else {
    $dbFile = RACINE . '/data/pret.sqlite';
}

define('DB_FILE', $dbFile);
