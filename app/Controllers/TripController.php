<?php
declare(strict_types=1);

namespace App\Controllers;

class TripController
{
    public function create(): void
{
    require_admin();

    $title = "Créer un trajet";

    $agencies = db()->query("SELECT id, name FROM agencies ORDER BY name")->fetchAll();
    $users = db()->query("SELECT id, first_name, last_name FROM users ORDER BY last_name, first_name")->fetchAll();

    ob_start();
    require __DIR__ . '/../Views/trips/create.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layouts/main.php';
}

    public function index(): void
    {
        require_login();

        $title = "Liste des trajets";

        $stmt = db()->query("
            SELECT 
                t.id,
                a1.name AS departure,
                a2.name AS arrival,
                t.departure_at,
                t.arrival_at,
                t.available_seats,
                t.total_seats
            FROM trips t
            JOIN agencies a1 ON a1.id = t.departure_agency_id
            JOIN agencies a2 ON a2.id = t.arrival_agency_id
            ORDER BY t.departure_at ASC
        ");

        $trips = $stmt->fetchAll();

        ob_start();
        require __DIR__ . '/../Views/trips/index.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }
    public function store(): void
{
    require_admin();

    $departure_agency_id = (int)($_POST['departure_agency_id'] ?? 0);
    $arrival_agency_id   = (int)($_POST['arrival_agency_id'] ?? 0);
    $departure_at        = $_POST['departure_at'] ?? '';
    $arrival_at          = $_POST['arrival_at'] ?? '';
    $total_seats         = (int)($_POST['total_seats'] ?? 0);
    $author_user_id      = (int)($_POST['author_user_id'] ?? 0);

    // Petites validations simples
    if ($departure_agency_id <= 0 || $arrival_agency_id <= 0 || $author_user_id <= 0 || $total_seats <= 0 || $departure_at === '' || $arrival_at === '') {
        set_flash("Veuillez remplir tous les champs.", "error");
        header('Location: /trips/create');
        exit;
    }

    if ($departure_agency_id === $arrival_agency_id) {
        set_flash("Le départ et la destination doivent être différents.", "error");
        header('Location: /trips/create');
        exit;
    }

    // datetime-local -> "YYYY-MM-DD HH:MM:SS"
    $departure_at_sql = str_replace('T', ' ', $departure_at) . ':00';
    $arrival_at_sql   = str_replace('T', ' ', $arrival_at) . ':00';

    $stmt = db()->prepare("
        INSERT INTO trips (
            departure_agency_id, arrival_agency_id,
            departure_at, arrival_at,
            total_seats, available_seats,
            author_user_id
        ) VALUES (
            :dep, :arr,
            :dep_at, :arr_at,
            :total, :available,
            :author
        )
    ");

    $stmt->execute([
        'dep' => $departure_agency_id,
        'arr' => $arrival_agency_id,
        'dep_at' => $departure_at_sql,
        'arr_at' => $arrival_at_sql,
        'total' => $total_seats,
        'available' => $total_seats,
        'author' => $author_user_id,
    ]);

    set_flash("Trajet créé avec succès ✅", "success");
    header('Location: /trips');
    exit;
}
public function show(int $id): void
{
    require_login();

    $stmt = db()->prepare("
        SELECT
            t.id,
            t.total_seats,
            t.available_seats,
            u.first_name,
            u.last_name,
            u.phone,
            u.email
        FROM trips t
        JOIN users u ON u.id = t.author_user_id
        WHERE t.id = :id
        LIMIT 1
    ");
    $stmt->execute(['id' => $id]);
    $trip = $stmt->fetch();

    if (!$trip) {
        set_flash("Trajet introuvable.", "error");
        header('Location: /trips');
        exit;
    }

    $title = "Détails du trajet";

    ob_start();
    require __DIR__ . '/../Views/trips/show.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layouts/main.php';
}

}
