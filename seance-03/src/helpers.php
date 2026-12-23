<?php
require_once __DIR__ . '/config.php';

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function render(string $template, array $data = []): void
{
    extract($data);

    ob_start();
    require TEMPLATE_PATH . '/' . $template . '.php';
    $content = ob_get_clean();

    require TEMPLATE_PATH . '/layout.php';
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
