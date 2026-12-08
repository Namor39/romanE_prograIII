<?php

namespace App\Controllers;

use App\Models\Vehiculo;
use App\Services\VehiculoService;

class VehiculoController
{
    private VehiculoService $vehiculoService;

    public function __construct()
    {
        $this->vehiculoService = new VehiculoService();
    }

    // Listar todos los vehículos
    public function index(): array
    {
        return [
            'success' => true,
            'data' => $this->vehiculoService->obtenerTodos(),
        ];
    }

    // Consultar un vehículo por su ID
    public function show(int $id): array
    {
        $vehiculo = $this->vehiculoService->buscarPorId($id);

        if (!$vehiculo) {
            return [
                'success' => false,
                'message' => 'Vehículo no encontrado.',
            ];
        }

        return [
            'success' => true,
            'data' => $vehiculo,
        ];
    }

    // Registrar un vehículo
    public function store(array $datos): array
    {
        $vehiculo = $this->vehiculoService->crear($datos);

        return [
            'success' => true,
            'message' => 'Vehículo registrado correctamente.',
            'data' => $vehiculo,
        ];
    }

    // Actualizar un vehículo
    public function update(int $id, array $datos): array
    {
        $vehiculo = $this->vehiculoService->buscarPorId($id);

        if (!$vehiculo) {
            return [
                'success' => false,
                'message' => 'Vehículo no encontrado.',
            ];
        }

        $vehiculo = $this->vehiculoService->actualizar(
            $vehiculo,
            $datos
        );

        return [
            'success' => true,
            'message' => 'Vehículo actualizado correctamente.',
            'data' => $vehiculo,
        ];
    }

    // Eliminar un vehículo
    public function destroy(int $id): array
    {
        $vehiculo = $this->vehiculoService->buscarPorId($id);

        if (!$vehiculo) {
            return [
                'success' => false,
                'message' => 'Vehículo no encontrado.',
            ];
        }

        $this->vehiculoService->eliminar($vehiculo);

        return [
            'success' => true,
            'message' => 'Vehículo eliminado correctamente.',
        ];
    }
}
