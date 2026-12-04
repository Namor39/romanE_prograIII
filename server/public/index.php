
<?php

header('Content-Type: application/json; charset=utf-8');

$response = [
    'success' => true,
    'message' => 'Servidor PHP funcionando correctamente',
    'version' => PHP_VERSION
];

echo json_encode($response);
