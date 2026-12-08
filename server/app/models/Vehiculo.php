<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehiculo extends Model
{
    protected $table = 'vehiculos';

    protected $fillable = [
        'patente',
        'marca',
        'modelo',
        'precio_por_dia',
        'disponible',
    ];

    protected $casts = [
        'precio_por_dia' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    // Un vehículo puede tener muchos alquileres
    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class, 'vehiculo_id');
    }
}

