<?php

namespace App\Repositories;

use App\Core\Database;
use App\Core\Flash;
use PDO;
use Exception;

class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function create(array $data)
    {
        $check = $this->db->prepare("
            SELECT id
            FROM users
            WHERE username = ?
            LIMIT 1
        ");

        $check->execute([
            trim($data['username'])
        ]);

        if ($check->fetch()) {

            Flash::error(
                'Benutzername existiert bereits'
            );

            header('Location: /users/create');
            exit;
        }

        $password = password_hash(
            $data['password'],
            PASSWORD_DEFAULT
        );

        $stmt = $this->db->prepare("
            INSERT INTO users (
                username,
                password,
                role
            ) VALUES (?, ?, ?)
        ");

        $result = $stmt->execute([
            trim($data['username']),
            $password,
            $data['role']
        ]);

        if (!$result) {
            throw new Exception(
                'Benutzer konnte nicht angelegt werden'
            );
        }

        $userId = $this->db->lastInsertId();

        $member = $this->db->prepare("
            INSERT INTO members (
                user_id,
                firstname,
                lastname,
                email
            ) VALUES (?, ?, ?, ?)
        ");

        $member->execute([
            $userId,
            trim($data['firstname']),
            trim($data['lastname']),
            trim($data['email'])
        ]);

        Flash::success(
            'Mitglied erfolgreich angelegt'
        );
    }
}
