//---------TEST SOURCETREE ---------
<?php

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use PDOException;

class AdminController
{
    private function db()
    {
        return Database::connect();
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard / Mitgliederliste
    |--------------------------------------------------------------------------
    */

    public function index(): void
{
    if (empty($_SESSION['user'])) {

        header('Location: /login');
        exit;
    }

    $role = $_SESSION['user']['role'] ?? '';

    if (
        $role !== 'admin' &&
        $role !== 'vorstand'
    ) {

        die('403 Zugriff verweigert');
    }

    $db = Database::connect();

    $stmt = $db->query(
        "
        SELECT
            members.*,
            users.username,
            users.role
        FROM members
        LEFT JOIN users
            ON users.id = members.user_id
        ORDER BY members.lastname ASC,
                 members.firstname ASC
        "
    );

    $members = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    View::render('admin/members', [
        'members' => $members
    ]);
}

    /*
    |--------------------------------------------------------------------------
    | Neues Mitglied anzeigen
    |--------------------------------------------------------------------------
    */

    public function createMember()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {

            die('403 Zugriff verweigert');
        }

        View::render('admin/member-create');
    }

    /*
    |--------------------------------------------------------------------------
    | Neues Mitglied speichern
    |--------------------------------------------------------------------------
    */

    public function storeMember()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {

            die('403 Zugriff verweigert');
        }

        try {

            $db = $this->db();

            /*
            |--------------------------------------------------------------------------
            | Benutzername prüfen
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

                header('Location: /members/create');
                exit;
            }

            /*
            |--------------------------------------------------------------------------
            | Benutzer anlegen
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
                ) VALUES (
                    ?, ?, ?
                )
            ");

            $user->execute([

                trim($_POST['username']),
                $password,
                trim($_POST['role'])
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

            $member->execute([

                $userId,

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
                'Mitglied angelegt';

        } catch (PDOException $e) {

            $_SESSION['error'] =
                'Fehler: ' . $e->getMessage();
        }

        header('Location: /members');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Mitglied bearbeiten
    |--------------------------------------------------------------------------
    */

    public function editMember()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {

            die('403 Zugriff verweigert');
        }

        $id = (int)($_GET['id'] ?? 0);

        $db = $this->db();

        $stmt = $db->prepare("
            SELECT
                members.*,
                users.username,
                users.role
            FROM members
            LEFT JOIN users
                ON users.id = members.user_id
            WHERE members.id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $member = $stmt->fetch();

        if (!$member) {

            die('Mitglied nicht gefunden');
        }

        View::render('admin/member-edit', [
            'member' => $member
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Mitglied speichern
    |--------------------------------------------------------------------------
    */

    public function updateMember()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {

            die('403 Zugriff verweigert');
        }

        try {

            $db = $this->db();

            /*
            |--------------------------------------------------------------------------
            | Benutzerkonto aktualisieren
            |--------------------------------------------------------------------------
            */

            $user = $db->prepare("
                UPDATE users
                SET
                    username = ?,
                    role = ?
                WHERE id = ?
            ");

            $user->execute([

                trim($_POST['username']),
                trim($_POST['role']),

                (int)$_POST['user_id']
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
                WHERE id = ?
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

                (int)$_POST['member_id']
            ]);

            $_SESSION['success'] =
                'Mitglied gespeichert';

        } catch (PDOException $e) {

            $_SESSION['error'] =
                'Fehler: ' . $e->getMessage();
        }

        header('Location: /members');
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | Mitglied löschen
    |--------------------------------------------------------------------------
    */

    public function deleteMember()
    {
        if (empty($_SESSION['user'])) {

            header('Location: /login');
            exit;
        }

        if (($_SESSION['user']['role'] ?? '') !== 'admin') {

            die('403 Zugriff verweigert');
        }

        $id = (int)($_GET['id'] ?? 0);

        $db = $this->db();

        /*
        |--------------------------------------------------------------------------
        | User-ID holen
        |--------------------------------------------------------------------------
        */

        $stmt = $db->prepare("
            SELECT user_id
            FROM members
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $member = $stmt->fetch();

        if (!$member) {

            die('Mitglied nicht gefunden');
        }

        /*
        |--------------------------------------------------------------------------
        | Mitglied löschen
        |--------------------------------------------------------------------------
        */

        $deleteMember = $db->prepare("
            DELETE FROM members
            WHERE id = ?
        ");

        $deleteMember->execute([$id]);

        /*
        |--------------------------------------------------------------------------
        | Benutzer löschen
        |--------------------------------------------------------------------------
        */

        $deleteUser = $db->prepare("
            DELETE FROM users
            WHERE id = ?
        ");

        $deleteUser->execute([
            $member['user_id']
        ]);

        $_SESSION['success'] =
            'Mitglied gelöscht';

        header('Location: /members');
        exit;
    }
}