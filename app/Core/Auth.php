<?php

namespace App\Core;

class Auth
{
    public static function check()
    {
        if (empty($_SESSION['user'])) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::check();

        if (($_SESSION['user']['role'] ?? '') !== $role) {
            http_response_code(403);
            die('403 Zugriff verweigert');
        }
    }
}
