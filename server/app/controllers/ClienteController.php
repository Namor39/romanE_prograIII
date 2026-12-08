<?php

namespace App\Controllers;

use App\Models\Cliente;
use App\Services\ClienteService;

class ClienteController
{
    private ClienteService $clienteService;

    public function __construct()
    {
        $this->clienteService = new ClienteService();
    }

    // Listar todos los clientes
    public function index(): array
    {
        return [
            'success' => true,
            'data' => $this->clienteService->obtenerTodos(),
        ];
    }

    // Consultar un cliente por su ID
    public function show(int $id): array
    {
        $cliente = $this->clienteService->buscarPorId($id);

        if (!$cliente) {
            return [
                'success' => false,
                'message' => 'Cliente no encontrado.',
            ];
        }

        return [
            'success' => true,
            'data' => $cliente,
        ];
    }

    // Registrar un cliente
    public function store(array $datos): array
    {
        $cliente = $this->clienteService->crear($datos);

        return [
            'success' => true,
            'message' => 'Cliente registrado correctamente.',
            'data' => $cliente,
        ];
    }

    // Actualizar un cliente
    public function update(int $id, array $datos): array
    {
        $cliente = $this->clienteService->buscarPorId($id);

        if (!$cliente) {
            return [
                'success' => false,
                'message' => 'Cliente no encontrado.',
            ];
        }

        $cliente = $this->clienteService->actualizar(
            $cliente,
            $datos
        );

        return [
            'success' => true,
            'message' => 'Cliente actualizado correctamente.',
            'data' => $cliente,
        ];
    }

    // Eliminar un cliente
    public function destroy(int $id): array
    {
        $cliente = $this->clienteService->buscarPorId($id);

        if (!$cliente) {
            return [
                'success' => false,
                'message' => 'Cliente no encontrado.',
            ];
        }

        $this->clienteService->eliminar($cliente);

        return [
            'success' => true,
            'message' => 'Cliente eliminado correctamente.',
        ];
    }
}
