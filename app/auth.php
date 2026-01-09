<?php
declare(strict_types=1);

function require_login(): void
{
    if (!isset($_SESSION['user'])) {
        set_flash("Veuillez vous connecter.", "error");
        header('Location: /login');
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if ((int)($_SESSION['user']['is_admin'] ?? 0) !== 1) {
        set_flash("Accès refusé (admin uniquement).", "error");
        header('Location: /');
        exit;
    }
}
