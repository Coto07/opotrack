<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Test extends Model
{
    protected $fillable = ['tema_id', 'tipo', 'aciertos', 'fallos', 'en_blanco', 'nota', 'tiempo_segundos' ];

    protected $casts = [
        'nota' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tema(): BelongsTo
    {
        return $this->belongsTo(Tema::class);
    }

    //Relación N:M con preguntas a través de la tabla intermedia test_pregunta
     public function preguntas(): BelongsToMany
    {
        return $this->belongsToMany(Pregunta::class, 'test_pregunta')
            ->withPivot('opcion_id', 'es_correcta')
            ->withTimestamps();
    }

    //Las respuetas del test (cada fila de test_pregunta)
    public function respuestas(): HasMany
    {
        return $this->hasMany(TestPregunta::class);
    }

    //Nota sobre 10: cada fallo resta medio acierto, las preguntas en blanco no puntúan
    public function calcularNota(): float
    {
        $total = $this->aciertos + $this->fallos + $this->en_blanco;

        if ($total === 0) {
            return 0;
        }

        $puntos = $this->aciertos - ($this->fallos / 2);

        return round(($puntos / $total) * 10, 2);
    }
}
