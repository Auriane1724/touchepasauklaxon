<?php
declare(strict_types=1);

session_start();

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/flash.php';
require __DIR__ . '/../app/config/db.php';
require __DIR__ . '/../app/auth.php';


use Buki\Router\Router;

$router = new Router([
    'paths' => [
        'controllers' => __DIR__ . '/../app/Controllers',
    ],
    'namespaces' => [
        'controllers' => 'App\\Controllers',
    ],
]);

// Accueil (test)
$router->get('/', 'HomeController@index');

// Connexion
$router->get('/login', 'AuthController@showLogin');
$router->post('/login', 'AuthController@login');
$router->get('/logout', 'AuthController@logout');

$router->get('/trips', 'TripController@index');
$router->get('/trips/create', 'TripController@create');
$router->get('/trips/(:number)', 'TripController@show');
$router->post('/trips', 'TripController@store');
$router->get('/admin', 'AdminController@index');

$router->get('/admin/agencies', 'AgencyController@index');
$router->get('/admin/agencies/create', 'AgencyController@create');
$router->post('/admin/agencies', 'AgencyController@store');
$router->post('/admin/agencies/(:number)/delete', 'AgencyController@delete');





$router->run();

