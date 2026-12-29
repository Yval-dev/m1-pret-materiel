<?php
define('RACINE', dirname(__DIR__));
if (!defined('DB_FILE')) {
    define('DB_FILE', RACINE . '/data/pret.sqlite');
}
define('TEMPLATE_PATH', RACINE . '/app/Views');
