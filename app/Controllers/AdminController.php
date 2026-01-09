<?php
declare(strict_types=1);

namespace App\Controllers;

class AdminController
{
    public function index(): void
    {
        require_admin();

        $title = "Espace admin";

        ob_start();
        require __DIR__ . '/../Views/admin/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
}
