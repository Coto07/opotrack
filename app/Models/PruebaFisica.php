<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PruebaFisica extends Model
{
    protected $table = 'pruebas_fisicas';

    protected $fillable = ['nombre', 'unidad', 'mayor_es_mejor'];

    protected $casts = [
        'mayor_es_mejor' => 'boolean',
    ];

    public function baremos(): HasMany
    {
        return $this->hasMany(Baremo::class);
    }

    public function marcas(): HasMany
    {
        return $this->hasMany(Marca::class);
    }

    // Busca el tramo del baremo en el que cae la marca y devuelve su puntuación.
    // Si la marca no entra en ningún tramo, devuelve null.
    public function calcularPuntuacion(float $valor): ?float
    {
        $tramo = $this->baremos()
        ->where('marca_min', '<=', $valor)
        ->where('marca_max', '>=', $valor)
        ->orderByDesc('puntuacion')
        ->first();

        return $tramo ? (float) $tramo->puntuacion : null;
    }
}
