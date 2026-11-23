<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pregunta extends Model
{
    protected $fillable = ['tema_id', 'enunciado'];

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }

    public function opciones(): HasMany
    {
        return $this->hasMany(Opcion::class);
    }

    //Devuelve solo la opción correcta
    public function opcionCorrecta(): HasOne
    {
        return $this->hasOne(Opcion::class)->where('es_correcta', true);
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'test_pregunta');
    }
}
