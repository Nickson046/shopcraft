<?php

namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = __DIR__ . '/../../app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            echo "<h1>View not found: {$view}</h1>";
            return;
        }

        // Capture the view output into $content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Inject into the layout
        require __DIR__ . '/../../app/Views/layouts/main.php';
    }
}