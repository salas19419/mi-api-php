<?php
// Inicia el archivo PHP

use CodeIgniter\Router\RouteCollection;
// Importa la clase RouteCollection de CodeIgniter para definir rutas

/**
 * @var RouteCollection $routes
 */
// Comentario de documentación que indica que $routes es una instancia de RouteCollection

// Grupo de rutas para la API REST
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    // Agrupa las rutas bajo el prefijo 'api' y utiliza el namespace App\Controllers\Api

    $routes->get('productos', 'ProductoController::index');
    // Define la ruta GET /api/productos y la asocia al método index() de ProductoController

    $routes->get('productos/(:num)', 'ProductoController::show/$1');
    // Define la ruta GET /api/productos/{id} donde {id} es un número y la asocia al método show($id)

    $routes->get('usuarios', 'UsuarioController::index');
    
    $routes->get('usuarios/(:num)', 'UsuarioController::show/$1');

    $routes->post('productos', 'ProductoController::store'); 
    //Si alguien envía un POST a /api/productos, ejecuta la función store"
    $routes->put('productos/(:num)', 'ProductoController::update/$1');
    $routes->delete('productos/(:num)', 'ProductoController::delete/$1');
});
// Cierra el grupo de rutas
