<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Baremo extends Model
{
    protected $fillable = ['prueba_fisica_id', 'sexo', 'marca_min', 'marca_max', 'puntuacion'];

    protected $casts = [
        'marca_min' => 'decimal:2',
        'marca_max' => 'decimal:2',
        'puntuacion' => 'decimal:2',
    ];

    public function PruebaFisica(): BelongsTo
    {
        return $this->belongsTo(PruebaFisica::class);
    }
}
