<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Marca extends Model
{
    protected $fillable = ['prueba_fisica_id', 'valor', 'puntuacion', 'fecha'];

    protected $casts = [
        'valor' => 'decimal:2',
        'puntuacion' => 'decimal:2',
        'fecha' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pruebaFisica(): BelongsTo
    {
        return $this->belongsTo(PruebaFisica::class);
    }
}
