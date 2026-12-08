
<?php

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

// Configurar la zona horaria de Argentina
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Ruta principal del backend
$basePath = dirname(__DIR__);

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable($basePath);
$dotenv->safeLoad();

// Cargar configuración de base de datos
$databaseConfig = require $basePath . '/config/database.php';

// Inicializar Eloquent
$capsule = new Capsule();
$capsule->addConnection($databaseConfig);
$capsule->setAsGlobal();
$capsule->bootEloquent();

return $capsule;
