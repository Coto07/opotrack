<?php

namespace App\Http\Controllers;

use App\Models\Tema;
use App\Models\Test;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    private array $mensajes = [
        'tema_id.required' => 'Elige un tema.',
        'tema_id.exists' => 'El tema elegido no existe.',
        'num_preguntas.required' => 'Elige cuántas preguntas quieres.',
        'num_preguntas.in' => 'El número de preguntas no es válido.',
    ];

    // Pantalla para elegir tema y número de preguntas
    public function create() 
    {

    //Solo se muestran los temas que tienen preguntas
    $temas = Tema::withCount('preguntas')
    ->orderBy('tipo')
    ->orderBy('numero')
    ->get()
    ->filter(fn ($tema) => $tema->preguntas_count >0);

    return view('tests.create', compact('temas'));
    }

    // Generar el test
    public function store(Request $request)
    {
        $datos = $request->validate([
        'tema_id' => ['required', 'exists:temas,id'],
        'num_preguntas' => ['required', Rule::in([5, 10, 20])],
        ],  $this->mensajes);

        $tema = Tema::findOrFail($datos['tema_id']);

        // Preguntas al azar del tema (si tiene menos de las pedidas, coge todas)
        $preguntaIds = $tema->preguntas()
        ->inRandomOrder()
        ->limit($datos['num_preguntas'])
        ->pluck('id');

        if ($preguntaIds->isEmpty()) {
            return back()->with('error', 'Este tema todavía no tiene preguntas');
        }

        // Se crea el test y se le asignan sus preguntas, todo o nada
        $test = DB::transaction(function () use ($request, $tema, $preguntaIds) {
            $test = new Test(['tema_id' => $tema->id, 'tipo' => 'tema']);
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

    // Pantalla del test o del resultado, si ya está corregido
    public function show(Request $request, Test $test)
    {
        // Un opositor solo puede ver SUS test
        abort_if($test->user_id !== $request->user()->id, 403, 'Este test no es tuyo.');

        // Se mezclan las preguntas y las opciones, pero siempre igual para el mismo test
        // (así si recargas la página no cambia el orden)
        $preguntas = $test->preguntas()
            ->with('opciones')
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

        return view('tests.show', compact('test', 'preguntas'));
    }

    // Corregir el test
    public function corregir(Request $request, Test $test)
    {
        abort_if($test->user_id !== $request->user()->id, 403, 'Este test no es tuyo');
    

    // Un test ya corregido no se puede volver a enviar
    if ($test->nota !== null) {
        return redirect()->route('tests.show', $test)->with('error', 'Este test ya está corregido');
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

        // La opción solo vale si es de esta pregunta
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

    // Se guarda todo junto, es decir, las respuestas de cada pregunta y la nota del test
    DB::transaction(function () use ($test, $filas, $aciertos, $fallos, $enBlanco) {
            foreach ($filas as $preguntaId => $datos) {
                $test->preguntas()->updateExistingPivot($preguntaId, $datos);
            }

            $test->aciertos = $aciertos;
            $test->fallos = $fallos;
            $test->en_blanco = $enBlanco;
            $test->nota = $test->calcularNota();
            $test->save();
        });

    return redirect()->route('tests.show', $test)->with('exito', 'Test corregido');
    
    }
}