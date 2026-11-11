<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestPregunta extends Model
{
    protected $table = 'test_pregunta';

    protected $fillable = ['test_id', 'pregunta_id', 'opcion_id', 'es_correcta'];

    protected $casts = [
        'es_correcta' => 'boolean',
    ];

    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class);
    }

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class);
    }

    //Puede ser null si la pregunta se dejó en blanco
    public function opcion(): BelongsTo
    {
        return $this->belongsTo(Opcion::class);
    }
}
