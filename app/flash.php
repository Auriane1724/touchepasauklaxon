<?php
declare(strict_types=1);

/**
 * Enregistre un message flash en session
 */
function set_flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type,
    ];
}

/**
 * Récupère le message flash (et le supprime)
 */
function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']); // affiché une seule fois

    return $flash;
}
