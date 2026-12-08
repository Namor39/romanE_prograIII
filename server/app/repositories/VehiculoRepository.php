<?php

namespace App\Repositories;

use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Collection;

class VehiculoRepository
{
    // Obtener todos los vehículos
    public function obtenerTodos(): Collection
    {
        return Vehiculo::all();
    }

    // Buscar un vehículo por su ID
    public function buscarPorId(int $id): ?Vehiculo
    {
        return Vehiculo::find($id);
    }

    // Registrar un vehículo
    public function crear(array $datos): Vehiculo
    {
        return Vehiculo::create($datos);
    }

    // Actualizar un vehículo
    public function actualizar(Vehiculo $vehiculo, array $datos): Vehiculo
    {
        $vehiculo->update($datos);

        return $vehiculo;
    }

    // Eliminar un vehículo
    public function eliminar(Vehiculo $vehiculo): bool
    {
        return $vehiculo->delete();
    }
}
