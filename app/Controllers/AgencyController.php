<?php
declare(strict_types=1);

namespace App\Controllers;

class AgencyController
{
    public function index(): void
    {
        require_admin();

        $title = "Agences";

        $agencies = db()->query("SELECT * FROM agencies ORDER BY name")->fetchAll();

        ob_start();
        require __DIR__ . '/../Views/agencies/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
    public function create(): void
{
    require_admin();

    $title = "Créer une agence";

    ob_start();
    require __DIR__ . '/../Views/agencies/create.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layouts/main.php';
}

public function store(): void
{
    require_admin();

    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        set_flash("Veuillez saisir un nom d'agence.", "error");
        header('Location: /admin/agencies/create');
        exit;
    }

    try {
        $stmt = db()->prepare("INSERT INTO agencies (name) VALUES (:name)");
        $stmt->execute(['name' => $name]);

        set_flash("Agence créée avec succès ✅", "success");
        header('Location: /admin/agencies'); // ✅ redirection liste après écriture
        exit;
    } catch (\PDOException $e) {
        // doublon (name UNIQUE) ou autre souci
        set_flash("Impossible de créer l'agence (nom déjà utilisé ?).", "error");
        header('Location: /admin/agencies/create');
        exit;
    }
}
public function delete(int $id): void
{
    require_admin();

    try {
        $stmt = db()->prepare("DELETE FROM agencies WHERE id = :id");
        $stmt->execute(['id' => $id]);

        set_flash("Agence supprimée ✅", "success");
        header('Location: /admin/agencies'); // ✅ redirection liste après écriture
        exit;
    } catch (\PDOException $e) {
        // Si une agence est utilisée par un trajet, la FK bloque (normal)
        set_flash("Impossible de supprimer : agence utilisée dans un trajet.", "error");
        header('Location: /admin/agencies');
        exit;
    }
}

}
