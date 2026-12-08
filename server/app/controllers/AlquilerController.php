<?php

namespace App\Controllers;

use App\Services\AlquilerService;

class AlquilerController
{
    private AlquilerService $alquilerService;

    public function __construct()
    {
        $this->alquilerService = new AlquilerService();
    }

    // Listar todos los alquileres
    public function index(): array
    {
        return [
            'success' => true,
            'data' => $this->alquilerService->obtenerTodos(),
        ];
    }

    // Listar alquileres activos
    public function activos(): array
    {
        return [
            'success' => true,
            'data' => $this->alquilerService->obtenerActivos(),
        ];
    }

    // Listar alquileres históricos
    public function historicos(): array
    {
        return [
            'success' => true,
            'data' => $this->alquilerService->obtenerHistoricos(),
        ];
    }

    // Consultar un alquiler por su ID
    public function show(int $id): array
    {
        $alquiler = $this->alquilerService->buscarPorId($id);

        if (!$alquiler) {
            return [
                'success' => false,
                'message' => 'Alquiler no encontrado.',
            ];
        }

        return [
            'success' => true,
            'data' => $alquiler,
        ];
    }

    // Registrar un nuevo alquiler
    public function store(array $datos): array
    {
        $alquiler = $this->alquilerService->crear($datos);

        return [
            'success' => true,
            'message' => 'Alquiler registrado correctamente.',
            'data' => $alquiler,
        ];
    }

    // Registrar la devolución de un vehículo
    public function devolver(int $id): array
    {
        $alquiler = $this->alquilerService->devolver($id);

        return [
            'success' => true,
            'message' => 'Devolución registrada correctamente.',
            'data' => $alquiler,
        ];
    }
}
