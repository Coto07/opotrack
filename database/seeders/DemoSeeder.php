<?php

namespace Database\Seeders;

use App\Models\Marca;
use App\Models\Pregunta;
use App\Models\PruebaFisica;
use App\Models\Rol;
use App\Models\Tema;
use App\Models\Test;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Usuario de demostración con 3 semanas de uso: tests, marcas físicas,
     * progreso del temario y sesiones de estudio. Sirve para enseñar la app con datos.
     * Usuario: demo@opotrack.test / demo1234
     */
    public function run(): void
    {
        // 1. El usuario (si ya existía, se borran sus datos para empezar de cero)
        $user = User::firstOrNew(['email' => 'demo@opotrack.test']);
        $user->name = 'Opositor Demo';
        $user->password = 'demo1234';
        $user->sexo = 'hombre';
        $user->rol_id = Rol::where('nombre', 'opositor')->value('id');
        $user->save();

        $user->tests()->delete();          // sus respuestas (test_pregunta) se borran solas por el cascade
        $user->marcas()->delete();
        $user->progresoTema()->delete();
        $user->sesionesEstudio()->delete();

        $temas = Tema::has('preguntas')->orderBy('tipo')->orderBy('numero')->get();

        // 2. Doce tests en las últimas 3 semanas, acertando cada vez un poco más
        for ($i = 0; $i < 12; $i++) {
            $fecha = now()->subDays(22 - $i * 2)->setTime(rand(9, 21), rand(0, 59));
            $probAcierto = 0.40 + $i * 0.04;          // del 40 % al 84 %
            $esSimulacro = $i % 4 === 3;              // uno de cada cuatro es simulacro
            $tema = $temas[$i % $temas->count()];

            $preguntas = ($esSimulacro ? Pregunta::query() : Pregunta::where('tema_id', $tema->id))
                ->with('opciones')
                ->inRandomOrder()
                ->limit(10)
                ->get();

            $aciertos = 0;
            $fallos = 0;
            $enBlanco = 0;
            $filas = [];

            foreach ($preguntas as $pregunta) {
                $azar = mt_rand() / mt_getrandmax();

                if ($azar < $probAcierto) {
                    $opcion = $pregunta->opciones->firstWhere('es_correcta', true);
                    $esCorrecta = true;
                    $aciertos++;
                } elseif ($azar < $probAcierto + (1 - $probAcierto) * 0.7) {
                    $opcion = $pregunta->opciones->where('es_correcta', false)->random();
                    $esCorrecta = false;
                    $fallos++;
                } else {
                    $opcion = null;   // en blanco
                    $esCorrecta = false;
                    $enBlanco++;
                }

                $filas[$pregunta->id] = ['opcion_id' => $opcion?->id, 'es_correcta' => $esCorrecta];
            }

            $test = new Test([
                'tema_id' => $esSimulacro ? null : $tema->id,
                'tipo' => $esSimulacro ? 'simulacro' : 'tema',
            ]);
            $test->user_id = $user->id;
            $test->aciertos = $aciertos;
            $test->fallos = $fallos;
            $test->en_blanco = $enBlanco;
            $test->nota = $test->calcularNota();
            $test->tiempo_segundos = rand(300, 540);
            $test->created_at = $fecha;   // fecha del pasado para que la gráfica tenga evolución
            $test->updated_at = $fecha;
            $test->save();

            $test->preguntas()->attach($filas);
        }

        // 3. Cuatro marcas por prueba física, una por semana, mejorando (de 4 a 7 puntos)
        foreach (PruebaFisica::all() as $prueba) {
            foreach ([4, 5, 6, 7] as $semana => $puntos) {
                $tramo = $prueba->baremos()->where('sexo', 'hombre')->where('puntuacion', $puntos)->first();
                if (! $tramo) {
                    continue;
                }

                // Una marca en mitad del tramo de esos puntos
                $valor = round(($tramo->marca_min + $tramo->marca_max) / 2, 2);

                $marca = new Marca([
                    'prueba_fisica_id' => $prueba->id,
                    'valor' => $valor,
                    'fecha' => now()->subWeeks(3 - $semana)->toDateString(),
                    'puntuacion' => $prueba->calcularPuntuacion($valor, 'hombre'),
                ]);
                $marca->user_id = $user->id;
                $marca->save();
            }
        }

        // 4. Progreso del temario: el primero dominado, el segundo en estudio y el resto pendientes
        $todos = Tema::orderBy('tipo')->orderBy('numero')->get();
        if ($todos->count() > 0) {
            $user->progresoTema()->create(['tema_id' => $todos[0]->id, 'estado' => 'dominado']);
        }
        if ($todos->count() > 1) {
            $user->progresoTema()->create(['tema_id' => $todos[1]->id, 'estado' => 'en_estudio']);
        }

        // 5. Sesiones de estudio alrededor de hoy (las pasadas, completadas)
        foreach ([-2, -1, 0, 1, 3] as $n => $dias) {
            $sesion = $user->sesionesEstudio()->create([
                'tema_id' => $todos[$n % $todos->count()]->id,
                'fecha' => now()->addDays($dias)->toDateString(),
            ]);
            $sesion->completada = $dias < 0;
            $sesion->save();
        }
    }
}