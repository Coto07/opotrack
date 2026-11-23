<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pregunta;
use App\Models\Tema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PreguntaController extends Controller
{
    private array $mensajes = [
        'tema_id.required' => 'Elige el tema al que pertenece la pregunta.',
        'tema_id.exists' => 'El tema elegido no existe.',
        'enunciado.required' => 'El enunciado es obligatorio.',
        'enunciado.max' => 'El enunciado no puede superar los 1000 caracteres.',
        'opciones.required' => 'Tienes que escribir las 3 opciones.',
        'opciones.size' => 'La pregunta tiene que tener exactamente 3 opciones.',
        'opciones.*.required' => 'Esta opción no puede estar vacía.',
        'opciones.*.max' => 'La opción no puede superar los 255 caracteres.',
        'opciones.*.distinct' => 'Hay dos opciones iguales.',
        'correcta.required' => 'Marca cuál es la opción correcta.',
        'correcta.in' => 'La opción correcta no es válida.',
    ];

    // Listado (con filtro por tema)
    public function index(Request $request)
    {
        $temaId = $request->query('tema_id');

        $preguntas = Pregunta::query()
            ->with(['tema', 'opcionCorrecta'])
            ->when($temaId, fn ($q) => $q->where('tema_id', $temaId))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $temas = Tema::orderBy('tipo')->orderBy('numero')->get();

        return view('admin.preguntas.index', compact('preguntas', 'temas', 'temaId'));
    }

    // Formulario de crear (si viene ?tema_id=X, el tema sale ya elegido)
    public function create(Request $request)
    {
        return view('admin.preguntas.create', [
            'pregunta' => new Pregunta(['tema_id' => $request->query('tema_id')]),
            'temas' => Tema::orderBy('tipo')->orderBy('numero')->get(),
            'opciones' => collect(),
            'correcta' => null,
        ]);
    }

    // Guardar pregunta + 3 opciones
    public function store(Request $request)
    {
        $datos = $this->validar($request);

        // Transacción: o se guarda todo, o no se guarda nada
        $pregunta = DB::transaction(function () use ($datos) {
            $pregunta = Pregunta::create([
                'tema_id' => $datos['tema_id'],
                'enunciado' => $datos['enunciado'],
            ]);

            foreach ($datos['opciones'] as $i => $texto) {
                $pregunta->opciones()->create([
                    'texto' => $texto,
                    'es_correcta' => $i === (int) $datos['correcta'],
                ]);
            }

            return $pregunta;
        });

        return redirect()
            ->route('admin.preguntas.index', ['tema_id' => $pregunta->tema_id])
            ->with('exito', 'Pregunta creada correctamente.');
    }

    // Formulario de editar
    public function edit(Pregunta $pregunta)
    {
        $opciones = $pregunta->opciones()->orderBy('id')->get();

        return view('admin.preguntas.edit', [
            'pregunta' => $pregunta,
            'temas' => Tema::orderBy('tipo')->orderBy('numero')->get(),
            'opciones' => $opciones,
            'correcta' => $opciones->search(fn ($o) => $o->es_correcta),
        ]);
    }

    // Guardar cambios
    public function update(Request $request, Pregunta $pregunta)
    {
        $datos = $this->validar($request);

        DB::transaction(function () use ($datos, $pregunta) {
            $pregunta->update([
                'tema_id' => $datos['tema_id'],
                'enunciado' => $datos['enunciado'],
            ]);

            // Se actualizan las opciones que ya existen (no se borran y se crean de nuevo)
            $opciones = $pregunta->opciones()->orderBy('id')->get();
            foreach ($opciones as $i => $opcion) {
                $opcion->update([
                    'texto' => $datos['opciones'][$i],
                    'es_correcta' => $i === (int) $datos['correcta'],
                ]);
            }
        });

        return redirect()
            ->route('admin.preguntas.index', ['tema_id' => $pregunta->tema_id])
            ->with('exito', 'Pregunta actualizada correctamente.');
    }

    // Borrar
    public function destroy(Pregunta $pregunta)
    {
        // Si ya ha salido en algún test, no se borra para no estropear el historial
        if ($pregunta->tests()->exists()) {
            return redirect()->route('admin.preguntas.index', ['tema_id' => $pregunta->tema_id])
                ->with('error', 'No se puede eliminar una pregunta que ya ha salido en algún test.');
        }

        $temaId = $pregunta->tema_id;
        $pregunta->delete(); // sus opciones se borran solas (cascade)

        return redirect()->route('admin.preguntas.index', ['tema_id' => $temaId])
            ->with('exito', 'Pregunta eliminada correctamente.');
    }

    // Validación común para crear y editar
    private function validar(Request $request): array
    {
        return $request->validate([
            'tema_id' => ['required', 'exists:temas,id'],
            'enunciado' => ['required', 'string', 'max:1000'],
            'opciones' => ['required', 'array', 'size:3'],
            'opciones.*' => ['required', 'string', 'max:255', 'distinct'],
            'correcta' => ['required', 'in:0,1,2'],
        ], $this->mensajes);
    }
}