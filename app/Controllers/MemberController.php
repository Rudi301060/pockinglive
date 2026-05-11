<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use PDOException;

class MemberController
{
    private function db()
    {
        return Database::connect();
    }

    /*
    |--------------------------------------------------------------------------
    | Profil anzeigen
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        $db = $this->db();

        $stmt = $db->prepare("
            SELECT
                members.*,
                users.username
            FROM members
            LEFT JOIN users
                ON users.id = members.user_id
            WHERE members.user_id = ?
            LIMIT 1
        ");

        $stmt->execute([
            $_SESSION['user']['id']
        ]);

        $member = $stmt->fetch();

        if (!$member) {

    View::render('members/member-missing');
    return;
}

        View::render('members/profile', [
            'member' => $member
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Alias für /profile
    |--------------------------------------------------------------------------
    */

    public function profile()
    {
        $this->index();
    }

    /*
    |--------------------------------------------------------------------------
    | Profil speichern
    |--------------------------------------------------------------------------
    */

    public function update()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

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
                AND id != ?
                LIMIT 1
            ");

            $check->execute([
                trim($_POST['username']),
                $_SESSION['user']['id']
            ]);

            if ($check->fetch()) {

                $_SESSION['error'] =
                    'Benutzername existiert bereits';

                header('Location: /profile');
                exit;
            }

            /*
            |--------------------------------------------------------------------------
            | User aktualisieren
            |--------------------------------------------------------------------------
            */

            $user = $db->prepare("
                UPDATE users
                SET username = ?
                WHERE id = ?
            ");

            $user->execute([
                trim($_POST['username']),
                $_SESSION['user']['id']
            ]);

            /*
            |--------------------------------------------------------------------------
            | Mitglied aktualisieren
            |--------------------------------------------------------------------------
            */

            $member = $db->prepare("
                UPDATE members
                SET
                    firstname = ?,
                    lastname = ?,
                    street = ?,
                    zip = ?,
                    city = ?,
                    email = ?,
                    phone = ?,
                    birthdate = ?
                WHERE user_id = ?
            ");

            $member->execute([

                trim($_POST['firstname']),
                trim($_POST['lastname']),

                trim($_POST['street']),
                trim($_POST['zip']),
                trim($_POST['city']),

                trim($_POST['email']),
                trim($_POST['phone']),

                $_POST['birthdate'] ?: null,

                $_SESSION['user']['id']
            ]);

            $_SESSION['success'] =
                'Profil gespeichert';

        } catch (PDOException $e) {

            $_SESSION['error'] =
                'Fehler: ' . $e->getMessage();
        }

        header('Location: /profile');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Alte Route weiterleiten
    |--------------------------------------------------------------------------
    */

    public function redirectProfile()
    {
        header('Location: /profile');
        exit;
    }
 
 
 	/*
    |--------------------------------------------------------------------------
    | Dreate fehlender member
    |--------------------------------------------------------------------------
 	*/
 	
 	public function create()
{
    if (empty($_SESSION['user'])) {

        header('Location: /login');
        exit;
    }

    View::render('members/create');
}

    /*
    |--------------------------------------------------------------------------
    | Store fehlender member
    |--------------------------------------------------------------------------
 	*/
	
	public function store()
{
    if (empty($_SESSION['user'])) {

        header('Location: /login');
        exit;
    }

    try {

        $db = $this->db();

        $stmt = $db->prepare("
            INSERT INTO members (
                user_id,
                firstname,
                lastname,
                street,
                zip,
                city,
                email,
                phone,
                birthdate
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([

            $_SESSION['user']['id'],

            trim($_POST['firstname']),
            trim($_POST['lastname']),

            trim($_POST['street']),
            trim($_POST['zip']),
            trim($_POST['city']),

            trim($_POST['email']),
            trim($_POST['phone']),

            $_POST['birthdate'] ?: null
        ]);

        die('GESPEICHERT');

    } catch (\PDOException $e) {

        die($e->getMessage());
    }
}
	
	//----------------------
	public function store1()
{
    if (empty($_SESSION['user'])) {

        header('Location: /login');
        exit;
    }

    try {

        $db = $this->db();

        $stmt = $db->prepare("
            INSERT INTO members (
                user_id,
                firstname,
                lastname,
                street,
                zip,
                city,
                email,
                phone,
                birthdate
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $stmt->execute([

            $_SESSION['user']['id'],

            trim($_POST['firstname']),
            trim($_POST['lastname']),

            trim($_POST['street']),
            trim($_POST['zip']),
            trim($_POST['city']),

            trim($_POST['email']),
            trim($_POST['phone']),

            $_POST['birthdate'] ?: null
        ]);

        $_SESSION['success'] =
            'Mitgliedsdaten gespeichert';

    } catch (PDOException $e) {

        $_SESSION['error'] =
            'Fehler: ' . $e->getMessage();
    }

    header('Location: /profile');
    exit;
}



//---------------------------------------------------------------------------------
}