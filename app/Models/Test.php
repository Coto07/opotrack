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

    //Nota sobre 10: cada acierto suma 1 y cada fallo resta 0,5, las preguntas en blanco no restan
    public function calcularNota(): float
    {
        $total = $this->aciertos + $this->fallos + $this->en_blanco;

        if ($total === 0) {
            return 0;
        }

        $nota = ($this->aciertos - $this->fallos / 2) / $total * 10;

        return round(max(0, $nota), 2);
    }

    // Título que se enseña en la pantalla del test y del resultado
    public function titulo(): string
    {
        return match ($this->tipo) {
            'simulacro' => 'Simulacro',
            'repaso' => 'Repaso de fallos',
            default => 'Tema ' . $this->tema?->numero . ': ' . $this->tema?->titulo,
        };
    }
}
