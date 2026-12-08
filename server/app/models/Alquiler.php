<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alquiler extends Model
{
    protected $table = 'alquileres';

    protected $fillable = [
        'vehiculo_id',
        'cliente_id',
        'fecha_inicio',
        'fecha_fin_prevista',
        'fecha_devolucion',
        'importe_total',
        'estado',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin_prevista' => 'date',
        'fecha_devolucion' => 'date',
        'importe_total' => 'decimal:2',
    ];

    // Un alquiler pertenece a un vehículo
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }

    // Un alquiler pertenece a un cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
