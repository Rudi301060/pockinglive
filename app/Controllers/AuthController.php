<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use PDO;

class AuthController
{
    private function db(): PDO
    {
        return Database::connect();
    }

    public function loginForm(): void
    {
        if (isset($_SESSION['user'])) {

            $this->redirectByRole(
                $_SESSION['user']['role']
            );
        }

        View::render('login');
    }

    public function login(): void
    {
        if (
            empty($_POST['username']) ||
            empty($_POST['password'])
        ) {

            $_SESSION['error'] =
                'Bitte Benutzername und Passwort eingeben';

            header('Location: /login');
            exit;
        }

        $db = $this->db();

        $stmt = $db->prepare(
            "SELECT * FROM users WHERE username = ? LIMIT 1"
        );

        $stmt->execute([
            trim($_POST['username'])
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            !$user ||
            !password_verify(
                $_POST['password'],
                $user['password']
            )
        ) {

            $_SESSION['error'] =
                'Login fehlgeschlagen';

            header('Location: /login');
            exit;
        }

        $_SESSION['user'] = [

            'id'       => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role']
        ];

        $this->redirectByRole($user['role']);
    }

    private function redirectByRole(string $role): void
    {
        $role = strtolower(trim($role));

        switch ($role) {

            case 'admin':

                header('Location: /dashboard');
                break;

            case 'vorstand':

                header('Location: /dashboard');
                break;

            case 'mitglied':

                header('Location: /profile');
                break;

            default:

                header('Location: /profile');
                break;
        }

        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: /login');
        exit;
    }
}