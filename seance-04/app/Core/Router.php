<?php
namespace App\Core;

class Router
{
    public function traiter(Request $request): void
    {
        $routes = require RACINE . '/config/routes.php';
        $methode = $request->methode();
        $chemin = $request->chemin();

        $cheminConnu = false;

        foreach ($routes as [$methodeRoute, $motif, $classeController, $methodeAction]) {
            if (preg_match($motif, $chemin, $matches) !== 1) {
                continue;
            }
            $cheminConnu = true;

            if ($methodeRoute !== $methode) {
                continue;
            }

            array_shift($matches);
            $params = array_map('intval', $matches);

            $controller = new $classeController();
            $controller->$methodeAction(...$params);
            return;
        }

        if ($cheminConnu) {
            http_response_code(405);
            (new \App\Controllers\AccueilController())->erreur405();
            return;
        }

        http_response_code(404);
        (new \App\Controllers\AccueilController())->erreur404();
    }
}
