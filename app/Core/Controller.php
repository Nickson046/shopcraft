<?php

namespace App\Core;

class Controller
{
    // Any controller can call $this->render('viewname', $data)
    protected function render(string $view, array $data = []): void
    {
        // Make all $data keys available as variables in the view
        extract($data);

        $viewFile = __DIR__ . '/../../app/Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "<h1>View not found: {$view}</h1>";
        }
    }
}