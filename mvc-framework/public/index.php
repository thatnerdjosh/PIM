<?php
declare(strict_types=1);

require __DIR__ . '/../core/bootstrap.php';

use Core\Router;
use App\Config;

$router = new Router(Config::BASE_URL);

$router->get('/', 'InventoryController@index');
$router->get('/inventory', 'InventoryController@index');
$router->get('/inventory/show/{id}', 'InventoryController@show');
$router->post('/inventory', 'InventoryController@store');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
