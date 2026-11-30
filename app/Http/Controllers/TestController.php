<?php

namespace App\Http\Controllers;

use App\Models\Pregunta;
use App\Models\Tema;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    // Tiempo que hay para cada pregunta
    private const SEGUNDOS_POR_PREGUNTA = 60;

    private array $mensajes = [
        'tipo.required' => 'Elige el tipo de test.',
        'tipo.in' => 'El tipo de test no es válido.',
        'tema_id.required_if' => 'Elige un tema.',
        'tema_id.exists' => 'El tema elegido no existe.',
        'num_preguntas.required' => 'Elige cuántas preguntas quieres.',
        'num_preguntas.in' => 'El número de preguntas no es válido.',
    ];

    // Pantalla para elegir el tipo de test
    public function create(Request $request)
    {
        // Solo se muestran los temas que tienen preguntas
        $temas = Tema::withCount('preguntas')
            ->orderBy('tipo')
            ->orderBy('numero')
            ->get()
            ->filter(fn ($tema) => $tema->preguntas_count > 0);

        $totalPreguntas = Pregunta::count();
        $numFalladas = $this->preguntasFalladas($request->user()->id)->count();

        return view('tests.create', compact('temas', 'totalPreguntas', 'numFalladas'));
    }

    // Generar el test (por tema, simulacro o repaso)
    public function store(Request $request)
    {
        $datos = $request->validate([
            'tipo' => ['required', Rule::in(['tema', 'simulacro', 'repaso'])],
            'tema_id' => ['nullable', 'required_if:tipo,tema', 'exists:temas,id'],
            'num_preguntas' => ['required', Rule::in([5, 10, 20])],
        ], $this->mensajes);

        $n = (int) $datos['num_preguntas'];

        // Cada tipo elige las preguntas de una forma distinta
        $preguntaIds = match ($datos['tipo']) {
            'tema' => Pregunta::where('tema_id', $datos['tema_id'])->inRandomOrder()->limit($n)->pluck('id'),
            'simulacro' => Pregunta::inRandomOrder()->limit($n)->pluck('id'),
            'repaso' => $this->preguntasFalladas($request->user()->id)->shuffle()->take($n)->values(),
        };

        if ($preguntaIds->isEmpty()) {
            $mensaje = match ($datos['tipo']) {
                'tema' => 'Este tema todavía no tiene preguntas.',
                'simulacro' => 'Todavía no hay preguntas.',
                'repaso' => 'No tienes preguntas falladas pendientes de repasar. ¡Bien hecho!',
            };

            return back()->withInput()->with('error', $mensaje);
        }

        // Se crea el test y se le asignan sus preguntas, todo o nada
        $test = DB::transaction(function () use ($request, $datos, $preguntaIds) {
            $test = new Test([
                'tema_id' => $datos['tipo'] === 'tema' ? $datos['tema_id'] : null,
                'tipo' => $datos['tipo'],
            ]);
            $test->user_id = $request->user()->id; // el dueño lo pone el sistema, nunca el formulario
            $test->save();

            // Cada pregunta empieza sin responder
            $test->preguntas()->attach(
                $preguntaIds->mapWithKeys(fn ($id) => [$id => ['es_correcta' => false]])
            );

            return $test;
        });

        return redirect()->route('tests.show', $test);
    }

    // Pantalla del test (o del resultado, si ya está corregido)
    public function show(Request $request, Test $test)
    {
        // Un opositor solo puede ver SUS test
        abort_if($test->user_id !== $request->user()->id, 403, 'Este test no es tuyo.');

        // Las preguntas y opciones salen "desordenadas", pero siempre en el mismo orden para el mismo test.
        // crc32 convierte un texto en un número: el mismo texto da siempre el mismo número.
        $preguntas = $test->preguntas()
            ->with(['opciones', 'tema'])
            ->get()
            ->sortBy(fn ($pregunta) => crc32($test->id . '-' . $pregunta->id))
            ->values();

        foreach ($preguntas as $pregunta) {
            $pregunta->setRelation('opciones', $pregunta->opciones
                ->sortBy(fn ($opcion) => crc32($test->id . '-' . $opcion->id))
                ->values());
        }

        // Si ya tiene nota, se enseña el resultado en vez del test
        if ($test->nota !== null) {
            return view('tests.resultado', compact('test', 'preguntas'));
        }

        // Tiempo restante calculado en el SERVIDOR desde que se creó el test
        $limite = $preguntas->count() * self::SEGUNDOS_POR_PREGUNTA;
        $restantes = max(0, $limite - (int) $test->created_at->diffInSeconds(now()));

        return view('tests.show', compact('test', 'preguntas', 'restantes'));
    }

    // Corregir el test (todo se hace en el servidor)
    public function corregir(Request $request, Test $test)
    {
        abort_if($test->user_id !== $request->user()->id, 403, 'Este test no es tuyo.');

        // Un test ya corregido no se puede volver a enviar
        if ($test->nota !== null) {
            if ($request->expectsJson()) {
                return response()->json([
                    'mensaje' => 'Este test ya está corregido.',
                    'url' => route('tests.show', $test),
                ], 409);
            }

            return redirect()->route('tests.show', $test)->with('error', 'Este test ya está corregido.');
        }

        // Lo que llega del formulario: [id de la pregunta => id de la opción elegida]
        $respuestas = $request->input('respuestas', []);
        if (! is_array($respuestas)) {
            $respuestas = [];
        }

        $preguntas = $test->preguntas()->with('opciones')->get();
        $aciertos = 0;
        $fallos = 0;
        $enBlanco = 0;
        $filas = [];

        foreach ($preguntas as $pregunta) {
            $opcionId = $respuestas[$pregunta->id] ?? null;

            // La opción solo vale si es de ESTA pregunta (por si alguien cambia el value con F12)
            $opcion = $opcionId ? $pregunta->opciones->firstWhere('id', (int) $opcionId) : null;

            if (! $opcion) {
                $enBlanco++;
                $esCorrecta = false;
            } elseif ($opcion->es_correcta) {
                $aciertos++;
                $esCorrecta = true;
            } else {
                $fallos++;
                $esCorrecta = false;
            }

            $filas[$pregunta->id] = ['opcion_id' => $opcion?->id, 'es_correcta' => $esCorrecta];
        }

        // Se guarda todo junto: las respuestas de cada pregunta y la nota del test
        DB::transaction(function () use ($test, $filas, $aciertos, $fallos, $enBlanco) {
            foreach ($filas as $preguntaId => $datos) {
                $test->preguntas()->updateExistingPivot($preguntaId, $datos);
            }

            $test->aciertos = $aciertos;
            $test->fallos = $fallos;
            $test->en_blanco = $enBlanco;

            // El tiempo también lo calcula el servidor (no se fía del navegador)
            $limite = count($filas) * self::SEGUNDOS_POR_PREGUNTA;
            $test->tiempo_segundos = min((int) $test->created_at->diffInSeconds(now()), $limite);

            $test->nota = $test->calcularNota();
            $test->save();
        });

        // Si viene por AJAX se responde con JSON; si no, se redirige como antes
        if ($request->expectsJson()) {
            return response()->json([
                'nota' => number_format($test->nota, 2, ',', '.'),
                'aprobado' => $test->nota >= 5,
                'aciertos' => $aciertos,
                'fallos' => $fallos,
                'en_blanco' => $enBlanco,
                'url' => route('tests.show', $test),
            ]);
        }

        return redirect()->route('tests.show', $test)->with('exito', 'Test corregido.');
    }

    // Preguntas que el usuario ha fallado y no ha vuelto a acertar después
    private function preguntasFalladas(int $userId): Collection
    {
        // Todas sus respuestas (sin contar las en blanco), de la más antigua a la más nueva
        $respuestas = DB::table('test_pregunta')
            ->join('tests', 'tests.id', '=', 'test_pregunta.test_id')
            ->where('tests.user_id', $userId)
            ->whereNotNull('tests.nota')
            ->whereNotNull('test_pregunta.opcion_id')
            ->orderBy('tests.id')
            ->get(['test_pregunta.pregunta_id', 'test_pregunta.es_correcta']);

        // keyBy se queda con la ÚLTIMA respuesta de cada pregunta
        // (si la fallaste y luego la acertaste, cuenta como acertada)
        return $respuestas
            ->keyBy('pregunta_id')
            ->filter(fn ($fila) => ! $fila->es_correcta)
            ->keys();
    }
}