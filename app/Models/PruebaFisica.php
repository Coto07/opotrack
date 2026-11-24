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

    
    // Busca en el baremo los puntos que corresponden a una marca, según el sexo
    public function calcularPuntuacion(float $valor, string $sexo): ?float
    {
        $baremo = $this->baremos()
            ->where('sexo', $sexo)
            ->where('marca_min', '<=', $valor)
            ->where('marca_max', '>=', $valor)
            ->orderByDesc('puntuacion')
            ->first();

        return $baremo?->puntuacion;
    }
}
