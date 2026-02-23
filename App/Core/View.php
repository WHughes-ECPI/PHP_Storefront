<?php
declare(strict_types=1);

final class View
{
    public static function render(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        // Used by the layout nav to highlight the current page.
        $currentRoute = $_GET['route'] ?? 'catalog';

        
        require_once __DIR__ . '/../Views/Layouts/header.php';
        require __DIR__ . '/../Views/' . $viewPath . '.php';
        require_once __DIR__ . '/../Views/Layouts/footer.php';
    }
}