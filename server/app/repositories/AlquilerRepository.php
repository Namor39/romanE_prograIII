<?php

namespace App\Repositories;

use App\Models\Alquiler;
use Illuminate\Database\Eloquent\Collection;

class AlquilerRepository
{
    // Obtener todos los alquileres
    public function obtenerTodos(): Collection
    {
        return Alquiler::with(['vehiculo', 'cliente'])->get();
    }

    // Obtener alquileres activos
    public function obtenerActivos(): Collection
    {
        return Alquiler::with(['vehiculo', 'cliente'])
            ->where('estado', 'activo')
            ->get();
    }

    // Obtener alquileres finalizados
    public function obtenerHistoricos(): Collection
    {
        return Alquiler::with(['vehiculo', 'cliente'])
            ->where('estado', 'finalizado')
            ->get();
    }

    // Buscar un alquiler por su ID
    public function buscarPorId(int $id): ?Alquiler
    {
        return Alquiler::with(['vehiculo', 'cliente'])->find($id);
    }

    // Registrar un alquiler
    public function crear(array $datos): Alquiler
    {
        return Alquiler::create($datos);
    }
}
