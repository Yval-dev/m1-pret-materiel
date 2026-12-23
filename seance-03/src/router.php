<?php
require_once __DIR__ . '/actions.php';
require_once __DIR__ . '/helpers.php';

function router(): void
{
    $routes = require __DIR__ . '/routes.php';
    $methode = $_SERVER['REQUEST_METHOD'];
    $chemin = chemin_courant();

    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $matches) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($matches);
        $params = array_map('intval', $matches);
        $action(...$params);
        return;
    }

    if ($chemin_connu) {
        http_response_code(405);
        render('erreur', ['title' => 'Erreur 405', 'message' => 'Méthode non autorisée pour cette adresse.']);
        return;
    }

    http_response_code(404);
    render('erreur', ['title' => 'Erreur 404', 'message' => 'Page introuvable.']);
}
