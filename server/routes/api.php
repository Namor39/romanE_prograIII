
<?php

use App\Controllers\VehiculoController;
use App\Controllers\ClienteController;
use App\Controllers\AlquilerController;

return [

    // Rutas de vehículos
    [
        'method' => 'GET',
        'path' => '/api/vehiculos',
        'controller' => VehiculoController::class,
        'action' => 'index',
    ],
    [
        'method' => 'GET',
        'path' => '/api/vehiculos/{id}',
        'controller' => VehiculoController::class,
        'action' => 'show',
    ],
    [
        'method' => 'POST',
        'path' => '/api/vehiculos',
        'controller' => VehiculoController::class,
        'action' => 'store',
    ],
    [
        'method' => 'PUT',
        'path' => '/api/vehiculos/{id}',
        'controller' => VehiculoController::class,
        'action' => 'update',
    ],
    [
        'method' => 'DELETE',
        'path' => '/api/vehiculos/{id}',
        'controller' => VehiculoController::class,
        'action' => 'destroy',
    ],

    // Rutas de clientes
    [
        'method' => 'GET',
        'path' => '/api/clientes',
        'controller' => ClienteController::class,
        'action' => 'index',
    ],
    [
        'method' => 'GET',
        'path' => '/api/clientes/{id}',
        'controller' => ClienteController::class,
        'action' => 'show',
    ],
    [
        'method' => 'POST',
        'path' => '/api/clientes',
        'controller' => ClienteController::class,
        'action' => 'store',
    ],
    [
        'method' => 'PUT',
        'path' => '/api/clientes/{id}',
        'controller' => ClienteController::class,
        'action' => 'update',
    ],
    [
        'method' => 'DELETE',
        'path' => '/api/clientes/{id}',
        'controller' => ClienteController::class,
        'action' => 'destroy',
    ],

    // Rutas de alquileres
    [
        'method' => 'GET',
        'path' => '/api/alquileres',
        'controller' => AlquilerController::class,
        'action' => 'index',
    ],
    [
        'method' => 'GET',
        'path' => '/api/alquileres/activos',
        'controller' => AlquilerController::class,
        'action' => 'activos',
    ],
    [
        'method' => 'GET',
        'path' => '/api/alquileres/historicos',
        'controller' => AlquilerController::class,
        'action' => 'historicos',
    ],
    [
        'method' => 'GET',
        'path' => '/api/alquileres/{id}',
        'controller' => AlquilerController::class,
        'action' => 'show',
    ],
    [
        'method' => 'POST',
        'path' => '/api/alquileres',
        'controller' => AlquilerController::class,
        'action' => 'store',
    ],
    [
        'method' => 'PUT',
        'path' => '/api/alquileres/{id}/devolucion',
        'controller' => AlquilerController::class,
        'action' => 'devolver',
    ],

];
