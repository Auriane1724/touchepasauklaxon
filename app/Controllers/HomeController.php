<?php
declare(strict_types=1);

namespace App\Controllers;

class HomeController
{
    public function index(): void
    {
        require_login();
        header('Location: /trips');
        exit;
    }
}
