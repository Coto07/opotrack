<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

#[Fillable(['name', 'email', 'password', 'sexo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class);
    }

    public function tests(): HasMany
    {
        return $this->hasMany(Test::class);
    }

    public function marcas(): HasMany
    {
        return $this->hasMany(Marca::class);
    }

    public function progresoTema(): HasMany
    {
        return $this->hasMany(ProgresoTema::class);
    }

    public function sesionesEstudio(): HasMany
    {
        return $this->hasMany(SesionEstudio::class);
    }

    //Comprueba si el usuario es administrador
    public function esAdmin(): bool
    {
        return $this->rol?->nombre === 'admin';
    }

    // Preguntas que ha fallado y no ha vuelto a acertar después
    public function preguntasFalladas(): Collection
    {
        // Todas sus respuestas (sin contar las en blanco), de la más antigua a la más nueva
        $respuestas = DB::table('test_pregunta')
        ->join('tests', 'tests.id', '=', 'test_pregunta.test_id')
        ->where('tests.user_id', $this->id)
        ->whereNotNull('tests.nota')
        ->whereNotNull('test_pregunta.opcion_id')
        ->orderBy('tests.id')
        ->get(['test_pregunta.pregunta_id', 'test_pregunta.es_correcta']);

        // keyBy se queda con la última respuesta de cada pregunta
        return $respuestas
        ->keyBy('pregunta_id')
        ->filter(fn($fila) => ! $fila->es_correcta)
        ->keys();
    }

    // Resumen del progreso del temario: cuántos temas tiene dominados, en estudio y pendientes
    public function resumenTemario(): array
    {
        $total = Tema::count();
        $estados = $this->progresoTema()->pluck('estado');

        $dominados = $estados->filter(fn ($estado) => $estado === 'dominado')->count();
        $enEstudio = $estados->filter(fn ($estado) => $estado === 'en_estudio')->count();

        return [
            'total' => $total,
            'dominados' => $dominados,
            'en_estudio' => $enEstudio,
            // Los temas que no ha marcado nunca también cuentan como pendientes
            'pendientes' => $total - $dominados - $enEstudio,
            'porcentaje' => $total > 0 ? round($dominados / $total * 100) : 0,
        ];
    }
}
