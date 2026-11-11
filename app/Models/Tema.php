<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tema extends Model
{
    protected $fillable = ['numero', 'titulo', 'descripcion', 'tipo'];

    public function preguntas(): HasMany
    {
        return $this->hasMany(Pregunta::class);
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class);
    }
}