<?php

namespace App\Services;

use App\Models\Cliente;
use App\Repositories\ClienteRepository;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;
use RuntimeException;

class ClienteService
{
    private ClienteRepository $clienteRepository;

    public function __construct()
    {
        $this->clienteRepository = new ClienteRepository();
    }

    // Obtener todos los clientes
    public function obtenerTodos(): Collection
    {
        return $this->clienteRepository->obtenerTodos();
    }

    // Buscar un cliente por su ID
    public function buscarPorId(int $id): ?Cliente
    {
        return $this->clienteRepository->buscarPorId($id);
    }

    // Registrar un cliente
    public function crear(array $datos): Cliente
    {
        $datos = $this->validarDatos($datos, true);

        $this->validarDniUnico($datos['dni']);

        return $this->clienteRepository->crear($datos);
    }

    // Actualizar un cliente
    public function actualizar(Cliente $cliente, array $datos): Cliente
    {
        $datos = $this->validarDatos($datos, false);

        if (isset($datos['dni'])) {
            $this->validarDniUnico($datos['dni'], $cliente);
        }

        return $this->clienteRepository->actualizar(
            $cliente,
            $datos
        );
    }

    // Validar los datos recibidos
    private function validarDatos(array $datos, bool $crear): array
    {
        $camposPermitidos = [
            'nombre',
            'dni',
            'licencia_conducir',
            'telefono',
        ];

        foreach ($datos as $campo => $valor) {
            if (!in_array($campo, $camposPermitidos, true)) {
                throw new InvalidArgumentException(
                    "El campo '{$campo}' no está permitido."
                );
            }
        }

        if ($crear) {
            $camposObligatorios = [
                'nombre',
                'dni',
                'licencia_conducir',
                'telefono',
            ];

            foreach ($camposObligatorios as $campo) {
                if (!array_key_exists($campo, $datos)) {
                    throw new InvalidArgumentException(
                        "El campo '{$campo}' es obligatorio."
                    );
                }
            }
        } elseif (empty($datos)) {
            throw new InvalidArgumentException(
                'Debe proporcionar al menos un campo para actualizar.'
            );
        }

        // Validar nombre
        if (array_key_exists('nombre', $datos)) {
            if (!is_string($datos['nombre'])) {
                throw new InvalidArgumentException(
                    'El nombre debe ser un texto.'
                );
            }

            $datos['nombre'] = trim($datos['nombre']);

            if (
                $datos['nombre'] === '' ||
                mb_strlen($datos['nombre']) > 120
            ) {
                throw new InvalidArgumentException(
                    'El nombre es obligatorio y no puede superar los 120 caracteres.'
                );
            }
        }

        // Validar DNI
        if (array_key_exists('dni', $datos)) {
            if (!is_string($datos['dni'])) {
                throw new InvalidArgumentException(
                    'El DNI debe ser un texto.'
                );
            }

            $datos['dni'] = trim($datos['dni']);

            if (
                $datos['dni'] === '' ||
                mb_strlen($datos['dni']) > 20
            ) {
                throw new InvalidArgumentException(
                    'El DNI es obligatorio y no puede superar los 20 caracteres.'
                );
            }
        }

        // Validar licencia de conducir
        if (array_key_exists('licencia_conducir', $datos)) {
            if (!is_string($datos['licencia_conducir'])) {
                throw new InvalidArgumentException(
                    'La licencia de conducir debe ser un texto.'
                );
            }

            $datos['licencia_conducir'] = trim(
                $datos['licencia_conducir']
            );

            if (
                $datos['licencia_conducir'] === '' ||
                mb_strlen($datos['licencia_conducir']) > 30
            ) {
                throw new InvalidArgumentException(
                    'La licencia de conducir es obligatoria y no puede superar los 30 caracteres.'
                );
            }
        }

        // Validar teléfono
        if (array_key_exists('telefono', $datos)) {
            if (!is_string($datos['telefono'])) {
                throw new InvalidArgumentException(
                    'El teléfono debe ser un texto.'
                );
            }

            $datos['telefono'] = trim($datos['telefono']);

            if (
                $datos['telefono'] === '' ||
                mb_strlen($datos['telefono']) > 30
            ) {
                throw new InvalidArgumentException(
                    'El teléfono es obligatorio y no puede superar los 30 caracteres.'
                );
            }
        }

        return $datos;
    }

    // Comprobar que el DNI no esté registrado por otro cliente
    private function validarDniUnico(
        string $dni,
        ?Cliente $clienteActual = null
    ): void {
        $consulta = Cliente::where('dni', $dni);

        if ($clienteActual !== null) {
            $consulta->where('id', '<>', $clienteActual->id);
        }

        if ($consulta->exists()) {
            throw new InvalidArgumentException(
                'Ya existe un cliente registrado con ese DNI.'
            );
        }
    }

    // Eliminar un cliente si no tiene alquileres asociados
    public function eliminar(Cliente $cliente): bool
    {
        if ($cliente->alquileres()->exists()) {
            throw new RuntimeException(
                'No se puede eliminar un cliente que tiene alquileres asociados.'
            );
        }

        return $this->clienteRepository->eliminar($cliente);
    }
}

