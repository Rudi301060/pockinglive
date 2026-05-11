<?php

namespace App\Controllers;

use App\Core\Auth;

use App\Core\Database;
use App\Core\View;
use PDOException;

class UserController
{

    public function __construct()
    {
        Auth::requireRole('admin');
    }


    private function db()
    {
        return Database::connect();
    }

    public function index()
    {
        $db = $this->db();

        $stmt = $db->query("
            SELECT
                members.*,
                users.username
            FROM members
            LEFT JOIN users
                ON users.id = members.user_id
            ORDER BY members.id DESC
        ");

        $users = $stmt->fetchAll();

        View::render('users/index', [
            'users' => $users
        ]);
    }

    public function create()
    {
        View::render('users/create');
    }

    public function store()
    {
        try {

            $db = $this->db();

            /*
            |--------------------------------------------------------------------------
            | Username prüfen
            |--------------------------------------------------------------------------
            */

            $check = $db->prepare("
                SELECT id
                FROM users
                WHERE username = ?
                LIMIT 1
            ");

            $check->execute([
                trim($_POST['username'])
            ]);

            if ($check->fetch()) {

                $_SESSION['error'] =
                    'Benutzername existiert bereits';

                header('Location: /users/create');
                exit;
            }

            /*
            |--------------------------------------------------------------------------
            | User anlegen
            |--------------------------------------------------------------------------
            */

            $password = password_hash(
                $_POST['password'],
                PASSWORD_DEFAULT
            );

            $user = $db->prepare("
                INSERT INTO users (
                    username,
                    password,
                    role
                ) VALUES (?, ?, ?)
            ");

            $user->execute([
                trim($_POST['username']),
                $password,
                'mitglied'
            ]);

            $userId = $db->lastInsertId();

            /*
            |--------------------------------------------------------------------------
            | Mitglied anlegen
            |--------------------------------------------------------------------------
            */

            $member = $db->prepare("
                INSERT INTO members (
                    user_id,
                    member_number,
                    firstname,
                    lastname,
                    street,
                    zip,
                    city,
                    email,
                    phone,
                    birthdate,
                    entry_date,
                    status,
                    contribution,
                    iban,
                    bic,
                    account_holder,
                    sepa_mandate_date,
                    sepa_mandate_reference,
                    notes
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
                )
            ");

            $member->execute([

                $userId,

                trim($_POST['member_number'] ?? ''),

                trim($_POST['firstname']),
                trim($_POST['lastname']),

                trim($_POST['street'] ?? ''),
                trim($_POST['zip'] ?? ''),
                trim($_POST['city'] ?? ''),

                trim($_POST['email']),

                trim($_POST['phone'] ?? ''),

                $_POST['birthdate'] ?: null,

                $_POST['entry_date'] ?: date('Y-m-d'),

                $_POST['status'] ?? 'aktiv',

                $_POST['contribution'] ?: 0.00,

                trim($_POST['iban'] ?? ''),
                trim($_POST['bic'] ?? ''),
                trim($_POST['account_holder'] ?? ''),

                $_POST['sepa_mandate_date'] ?: null,

                trim($_POST['sepa_mandate_reference'] ?? ''),

                trim($_POST['notes'] ?? '')
            ]);

            $_SESSION['success'] =
                'Mitglied erfolgreich gespeichert';

        } catch (PDOException $e) {

            $_SESSION['error'] =
                'Datenbankfehler: ' . $e->getMessage();
        }

        header('Location: /users');
        exit;
    }
}