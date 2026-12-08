<?php

namespace App\Repositories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Collection;

class ClienteRepository
{
    // Obtener todos los clientes
    public function obtenerTodos(): Collection
    {
        return Cliente::all();
    }

    // Buscar un cliente por su ID
    public function buscarPorId(int $id): ?Cliente
    {
        return Cliente::find($id);
    }

    // Registrar un cliente
    public function crear(array $datos): Cliente
    {
        return Cliente::create($datos);
    }

    // Actualizar un cliente
    public function actualizar(Cliente $cliente, array $datos): Cliente
    {
        $cliente->update($datos);

        return $cliente;
    }

    // Eliminar un cliente
    public function eliminar(Cliente $cliente): bool
    {
        return $cliente->delete();
    }
}
