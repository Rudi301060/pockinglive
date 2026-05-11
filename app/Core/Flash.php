<?php

namespace App\Core;

class Flash
{
    public static function success(string $message)
    {
        $_SESSION['success'] = $message;
    }

    public static function error(string $message)
    {
        $_SESSION['error'] = $message;
    }

    public static function warning(string $message)
    {
        $_SESSION['warning'] = $message;
    }

    public static function get(string $key)
    {
        if (!isset($_SESSION[$key])) {
            return null;
        }

        $message = $_SESSION[$key];

        unset($_SESSION[$key]);

        return $message;
    }
}
