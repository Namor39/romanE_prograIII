<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'dni',
        'licencia_conducir',
        'telefono',
    ];

    // Un cliente puede tener muchos alquileres
    public function alquileres(): HasMany
    {
        return $this->hasMany(Alquiler::class, 'cliente_id');
    }
}
