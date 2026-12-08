<?php

namespace App\Core;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;
use JsonException;
use PDOException;
use RuntimeException;
use Throwable;

class Router
{
    private array $routes = [];

    // Registrar una ruta HTTP
    public function add(
        string $method,
        string $path,
        string $controller,
        string $action
    ): void {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    // Procesar la solicitud
    public function dispatch(): void
    {
        try {
            $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

            $uri = parse_url(
                $_SERVER['REQUEST_URI'] ?? '/',
                PHP_URL_PATH
            );

            if (!is_string($uri)) {
                $uri = '/';
            }

            $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

            $basePath = rtrim(
                str_replace('\\', '/', dirname($scriptName)),
                '/'
            );

            if ($basePath !== '' && $basePath !== '/') {
                if ($uri === $basePath) {
                    $uri = '/';
                } elseif (str_starts_with($uri, $basePath . '/')) {
                    $uri = substr($uri, strlen($basePath));
                }
            }

            $uri = rtrim($uri, '/') ?: '/';

            foreach ($this->routes as $route) {
                $pattern = preg_replace(
                    '/\{id\}/',
                    '([0-9]+)',
                    $route['path']
                );

                $pattern = '#^' . $pattern . '$#';

                if (
                    $route['method'] === $method &&
                    preg_match($pattern, $uri, $matches)
                ) {
                    array_shift($matches);

                    $controllerClass = $route['controller'];
                    $action = $route['action'];

                    $datos = [];

                    // Leer el cuerpo JSON
                    if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
                        $contenido = file_get_contents('php://input');

                        $json = json_decode(
                            $contenido,
                            false,
                            512,
                            JSON_THROW_ON_ERROR
                        );

                        if (!$json instanceof \stdClass) {
                            $this->responder([
                                'success' => false,
                                'message' => 'El cuerpo JSON debe ser un objeto válido.',
                            ], 400);

                            return;
                        }

                        $datos = (array) $json;
                    }

                    // Instanciar el controlador
                    $controller = new $controllerClass();

                    // Ejecutar la acción correspondiente
                    if ($action === 'store') {
                        $resultado = $controller->$action($datos);
                    } elseif ($action === 'update') {
                        $resultado = $controller->$action(
                            (int) $matches[0],
                            $datos
                        );
                    } elseif (
                        in_array(
                            $action,
                            ['show', 'destroy', 'devolver'],
                            true
                        )
                    ) {
                        $resultado = $controller->$action(
                            (int) $matches[0]
                        );
                    } else {
                        $resultado = $controller->$action();
                    }

                    // Determinar el código HTTP
                    $status = 200;

                    if (($resultado['success'] ?? true) === false) {
                        $status = in_array(
                            $action,
                            ['show', 'update', 'destroy'],
                            true
                        ) ? 404 : 400;
                    }

                    $this->responder($resultado, $status);

                    return;
                }
            }

            // Ruta inexistente
            $this->responder([
                'success' => false,
                'message' => 'Ruta no encontrada.',
            ], 404);

        } catch (JsonException $e) {

            // JSON inválido
            $this->responder([
                'success' => false,
                'message' => 'El cuerpo de la solicitud contiene JSON inválido.',
            ], 400);

        } catch (ModelNotFoundException $e) {

            // Registro inexistente
            $this->responder([
                'success' => false,
                'message' => 'El alquiler indicado no existe.',
            ], 404);

        } catch (InvalidArgumentException $e) {

            // Error de validación
            $this->responder([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (PDOException $e) {

            // Error de conexión o ejecución de base de datos
            error_log($e->getMessage());

            $this->responder([
                'success' => false,
                'message' => 'Error en la operación de base de datos.',
            ], 500);

        } catch (RuntimeException $e) {

            // Conflicto con las reglas del negocio
            $this->responder([
                'success' => false,
                'message' => $e->getMessage(),
            ], 409);

        } catch (Throwable $e) {

            // Error interno del servidor
            error_log($e->getMessage());

            $this->responder([
                'success' => false,
                'message' => 'Error interno del servidor.',
            ], 500);
        }
    }

    // Enviar respuesta JSON
    private function responder(
        array $respuesta,
        int $status = 200
    ): void {
        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $respuesta,
            JSON_UNESCAPED_UNICODE |
            JSON_PRETTY_PRINT |
            JSON_INVALID_UTF8_SUBSTITUTE
        );
    }
}
