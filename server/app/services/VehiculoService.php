<?php

namespace App\Services;

use App\Models\Vehiculo;
use App\Repositories\VehiculoRepository;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;
use RuntimeException;

class VehiculoService
{
    private VehiculoRepository $vehiculoRepository;

    public function __construct()
    {
        $this->vehiculoRepository = new VehiculoRepository();
    }

    // Obtener todos los vehículos
    public function obtenerTodos(): Collection
    {
        return $this->vehiculoRepository->obtenerTodos();
    }

    // Buscar un vehículo por su ID
    public function buscarPorId(int $id): ?Vehiculo
    {
        return $this->vehiculoRepository->buscarPorId($id);
    }

    // Registrar un vehículo
    public function crear(array $datos): Vehiculo
    {
        $datos = $this->validarDatos($datos, true);

        $this->validarPatenteUnica($datos['patente']);

        return $this->vehiculoRepository->crear($datos);
    }

    // Actualizar un vehículo
    public function actualizar(Vehiculo $vehiculo, array $datos): Vehiculo
    {
        $datos = $this->validarDatos($datos, false);

        if (isset($datos['patente'])) {
            $this->validarPatenteUnica(
                $datos['patente'],
                $vehiculo
            );
        }

        return $this->vehiculoRepository->actualizar(
            $vehiculo,
            $datos
        );
    }

    // Validar los datos recibidos
    private function validarDatos(array $datos, bool $crear): array
    {
        $camposPermitidos = [
            'patente',
            'marca',
            'modelo',
            'precio_por_dia',
            'disponible',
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
                'patente',
                'marca',
                'modelo',
                'precio_por_dia',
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

        // Validar patente
        if (array_key_exists('patente', $datos)) {
            if (!is_string($datos['patente'])) {
                throw new InvalidArgumentException(
                    'La patente debe ser un texto.'
                );
            }

            $datos['patente'] = strtoupper(trim($datos['patente']));

            if ($datos['patente'] === '' || strlen($datos['patente']) > 15) {
                throw new InvalidArgumentException(
                    'La patente es obligatoria y no puede superar los 15 caracteres.'
                );
            }
        }

        // Validar marca
        if (array_key_exists('marca', $datos)) {
            if (!is_string($datos['marca'])) {
                throw new InvalidArgumentException(
                    'La marca debe ser un texto.'
                );
            }

            $datos['marca'] = trim($datos['marca']);

            if ($datos['marca'] === '' || mb_strlen($datos['marca']) > 60) {
                throw new InvalidArgumentException(
                    'La marca es obligatoria y no puede superar los 60 caracteres.'
                );
            }
        }

        // Validar modelo
        if (array_key_exists('modelo', $datos)) {
            if (!is_string($datos['modelo'])) {
                throw new InvalidArgumentException(
                    'El modelo debe ser un texto.'
                );
            }

            $datos['modelo'] = trim($datos['modelo']);

            if ($datos['modelo'] === '' || mb_strlen($datos['modelo']) > 60) {
                throw new InvalidArgumentException(
                    'El modelo es obligatorio y no puede superar los 60 caracteres.'
                );
            }
        }

        // Validar precio diario
        if (array_key_exists('precio_por_dia', $datos)) {
            $precio = $datos['precio_por_dia'];

            if (
                !is_numeric($precio) ||
                !is_finite((float) $precio) ||
                !preg_match('/^\d{1,8}(\.\d{1,2})?$/', (string) $precio) ||
                (float) $precio <= 0
            ) {
                throw new InvalidArgumentException(
                    'El precio diario debe ser numérico, positivo y tener como máximo dos decimales.'
                );
            }

            $datos['precio_por_dia'] = number_format(
                (float) $precio,
                2,
                '.',
                ''
            );
        }

        // Validar disponibilidad
        if (array_key_exists('disponible', $datos)) {
            $disponible = $datos['disponible'];

            if (!in_array($disponible, [true, false, 0, 1, '0', '1'], true)) {
                throw new InvalidArgumentException(
                    'La disponibilidad debe ser un valor booleano válido.'
                );
            }

            $datos['disponible'] = (bool) $disponible;
        }

        return $datos;
    }

    // Comprobar que la patente no esté registrada
    private function validarPatenteUnica(
        string $patente,
        ?Vehiculo $vehiculoActual = null
    ): void {
        $consulta = Vehiculo::where('patente', $patente);

        if ($vehiculoActual !== null) {
            $consulta->where('id', '<>', $vehiculoActual->id);
        }

        if ($consulta->exists()) {
            throw new InvalidArgumentException(
                'Ya existe un vehículo registrado con esa patente.'
            );
        }
    }

    // Eliminar un vehículo si no tiene alquileres asociados
    public function eliminar(Vehiculo $vehiculo): bool
    {
        if ($vehiculo->alquileres()->exists()) {
            throw new RuntimeException(
                'No se puede eliminar un vehículo que tiene alquileres asociados.'
            );
        }

        return $this->vehiculoRepository->eliminar($vehiculo);
    }
}
