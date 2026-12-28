<?php
namespace App\Core;

abstract class Controller
{
    protected function render(string $vue, array $donnees = []): void
    {
        extract($donnees);

        ob_start();
        require TEMPLATE_PATH . '/' . $vue . '.php';
        $content = ob_get_clean();

        require TEMPLATE_PATH . '/layout.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
