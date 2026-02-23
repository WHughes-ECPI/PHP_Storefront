<?php
declare(strict_types=1);

abstract class Controller
{
    protected function render(string $viewPath, array $data = []): void
    {
        View::render($viewPath, $data);
    }

    protected function redirect(string $route): void
    {
        // Route values may contain slashes (e.g., "cart/update"), so URL-encode them.
        header('Location: index.php?route=' . urlencode($route));
        exit;
    }

    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Method Not Allowed';
            exit;
        }
    }
}
