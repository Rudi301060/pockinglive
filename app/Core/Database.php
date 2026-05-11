<?php

namespace App\Core;

use PDO;

class Database
{
    public static function connect(): PDO
    {
        static $pdo = null;

        if ($pdo) {
            return $pdo;
        }

        $config = require BASE_PATH . '/config/database.php';

        $pdo = new PDO(
            'mysql:host=' . $config['host'] .
            ';dbname=' . $config['dbname'] .
            ';charset=utf8mb4',
            $config['user'],
            $config['pass']
        );

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        return $pdo;
    }
}
