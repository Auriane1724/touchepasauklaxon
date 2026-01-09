<?php
declare(strict_types=1);

namespace App\Controllers;

class AuthController
{
    public function showLogin(): void
    {
        $title = "Connexion";

        ob_start();
        require __DIR__ . '/../Views/auth/login.php';
        $content = ob_get_clean();

        require __DIR__ . '/../Views/layouts/main.php';
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            set_flash("Veuillez remplir tous les champs.", "error");
            header('Location: /login');
            exit;
        }

        $stmt = db()->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            set_flash("Email ou mot de passe incorrect.", "error");
            header('Location: /login');
            exit;
        }

        // Connexion OK : on stocke l'utilisateur en session
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'is_admin' => (int)$user['is_admin'],
        ];

        set_flash("Connexion réussie ✅", "success");
        header('Location: /');
        exit;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);

        set_flash("Déconnexion réussie ✅", "success");
        header('Location: /login');
        exit;
    }
}
