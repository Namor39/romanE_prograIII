
<?php

// Cargar el autoload de Composer
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Inicializar la aplicación y Eloquent
require dirname(__DIR__) . '/bootstrap/app.php';

// Cargar las rutas de la API
$rutas = require dirname(__DIR__) . '/routes/api.php';

// Crear el enrutador
$router = new App\Core\Router();

// Registrar cada ruta
foreach ($rutas as $ruta) {
    $router->add(
        $ruta['method'],
        $ruta['path'],
        $ruta['controller'],
        $ruta['action']
    );
}

// Procesar la solicitud HTTP
$router->dispatch();
