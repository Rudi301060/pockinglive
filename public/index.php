<?php

declare(strict_types=1);

session_start();

/*
|--------------------------------------------------------------------------
| Basis-Pfad
|--------------------------------------------------------------------------
*/

define('BASE_PATH', dirname(__DIR__));
define('APP_ROOT', BASE_PATH);


/*
|--------------------------------------------------------------------------
| Autoloader
|--------------------------------------------------------------------------
*/

require BASE_PATH . '/app/Core/Autoloader.php';

use App\Core\Router;

/*
|--------------------------------------------------------------------------
| Router starten
|--------------------------------------------------------------------------
*/

$router = new Router();

/*
|--------------------------------------------------------------------------
| Startseite
|--------------------------------------------------------------------------
*/

$router->get('/', 'AuthController@loginForm');

/*
|--------------------------------------------------------------------------
| Login / Logout
|--------------------------------------------------------------------------
*/

$router->get('/login', 'AuthController@loginForm');

$router->post('/login', 'AuthController@login');

$router->get('/logout', 'AuthController@logout');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

$router->get('/dashboard', 'AdminController@index');

/*
|--------------------------------------------------------------------------
| Eigenes Profil
|--------------------------------------------------------------------------
*/

$router->get('/profile', 'MemberController@profile');

$router->post('/profile/update', 'MemberController@update');

/*
|--------------------------------------------------------------------------
| Fehlende Mitgliedsdaten ergänzen
|--------------------------------------------------------------------------
*/

$router->get('/profile/create', 'MemberController@create');

$router->post('/profile/store', 'MemberController@store');

/*
|--------------------------------------------------------------------------
| Mitgliederverwaltung (Admin)
|--------------------------------------------------------------------------
*/

$router->get('/members', 'AdminController@index');

$router->get('/members/create', 'AdminController@createMember');

$router->post('/members/store', 'AdminController@storeMember');

$router->get('/members/edit', 'AdminController@editMember');

$router->post('/members/update', 'AdminController@updateMember');

$router->get('/members/delete', 'AdminController@deleteMember');

/*
|--------------------------------------------------------------------------
| Benutzerverwaltung (Admin)
|--------------------------------------------------------------------------
*/

$router->get('/users', 'UserController@index');

$router->get('/users/create', 'UserController@create');

$router->post('/users/store', 'UserController@store');

$router->get('/users/edit', 'UserController@edit');

$router->post('/users/update', 'UserController@update');

$router->get('/users/delete', 'UserController@delete');

/*
|--------------------------------------------------------------------------
| Alte Routen umleiten
|--------------------------------------------------------------------------
*/

$router->get('/mitglied', 'MemberController@redirectProfile');

/*
|--------------------------------------------------------------------------
| Router ausführen
|--------------------------------------------------------------------------
*/

$router->run();