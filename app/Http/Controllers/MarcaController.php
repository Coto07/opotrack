<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use App\Models\PruebaFisica;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    private array $mensajes = [
        'prueba_fisica_id.required' => 'Elige la prueba.',
        'prueba_fisica_id.exists' => 'La prueba elegida no existe.',
        'valor.required' => 'Escribe tu marca.',
        'valor.numeric' => 'La marca tiene que ser un número (o un tiempo como 2:50).',
        'valor.gt' => 'La marca tiene que ser mayor que 0.',
        'valor.max' => 'La marca es demasiado grande.',
        'fecha.required' => 'Indica la fecha.',
        'fecha.date' => 'La fecha no es válida.',
        'fecha.before_or_equal' => 'La fecha no puede ser posterior a hoy.',
    ];

    // PÁGINA DE PRUEBAS FÍSICAS DEL OPOSITOR
    public function index(Request $request)
    {
        $user = $request->user();
        $pruebas = PruebaFisica::orderBy('nombre')->get();

        // Todas sus marcas, de la más antigua a la más nueva, separadas por prueba
        $porPrueba = $user->marcas()
            ->orderBy('fecha')
            ->orderBy('id')
            ->get()
            ->groupBy('prueba_fisica_id');

        $resumen = [];
        $graficas = [];

        foreach ($pruebas as $prueba) {
            $suyas = $porPrueba->get($prueba->id, collect());

            // La mejor marca depende de la prueba: en saltos la más alta, en carreras la más baja
            // (float) porque los decimales llegan de MySQL como texto y "95" > "170" como texto
            $mejor = $prueba->mayor_es_mejor
                ? $suyas->sortByDesc(fn ($m) => (float) $m->valor)->first()
                : $suyas->sortBy(fn ($m) => (float) $m->valor)->first();

            $resumen[] = ['prueba' => $prueba, 'ultima' => $suyas->last(), 'mejor' => $mejor];

            $graficas[$prueba->id] = [
                'etiquetas' => $suyas->map(fn ($m) => $m->fecha->format('d/m'))->values(),
                'puntos' => $suyas->map(fn ($m) => $m->puntuacion !== null ? (float) $m->puntuacion : null)->values(),
                'marcas' => $suyas->map(fn ($m) => $prueba->formatearMarca($m->valor))->values(),
            ];
        }

        // "Nota física": media de los puntos de su ÚLTIMA marca en cada prueba
        $ultimas = collect($resumen)->pluck('ultima')->filter(fn ($m) => $m && $m->puntuacion !== null);
        $notaFisica = $ultimas->isNotEmpty() ? $ultimas->avg(fn ($m) => (float) $m->puntuacion) : null;

        // Tabla con todas sus marcas, de la más nueva a la más antigua
        $historial = $user->marcas()
            ->with('pruebaFisica')
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(10);

        return view('marcas.index', compact('pruebas', 'resumen', 'graficas', 'notaFisica', 'historial'));
    }

    // GUARDAR UNA MARCA
    public function store(Request $request)
    {
        $user = $request->user();

        // Sin sexo no se puede saber qué baremo usar (por ejemplo, el administrador)
        if (! $user->sexo) {
            return back()->with('error', 'Para registrar marcas necesitas tener indicado tu sexo, porque los baremos son distintos para hombres y mujeres.');
        }

        // Si escribe un tiempo como 2:50, se pasa a segundos (170) antes de validar
        $request->merge(['valor' => $this->convertirValor($request->input('valor'))]);

        $datos = $request->validate([
            'prueba_fisica_id' => ['required', 'exists:pruebas_fisicas,id'],
            'valor' => ['required', 'numeric', 'gt:0', 'max:9999'],
            'fecha' => ['required', 'date', 'before_or_equal:today'],
        ], $this->mensajes);

        $prueba = PruebaFisica::findOrFail($datos['prueba_fisica_id']);

        // Los puntos los calcula el servidor con el baremo de la prueba y el sexo del usuario
        $marca = new Marca([
            'prueba_fisica_id' => $prueba->id,
            'valor' => $datos['valor'],
            'fecha' => $datos['fecha'],
            'puntuacion' => $prueba->calcularPuntuacion((float) $datos['valor'], $user->sexo),
        ]);
        $marca->user_id = $user->id; // el dueño lo pone el sistema, nunca el formulario
        $marca->save();

        $mensaje = $marca->puntuacion !== null
            ? 'Marca guardada: ' . $prueba->formatearMarca($marca->valor) . ' = ' . ($marca->puntuacion + 0) . ' puntos.'
            : 'Marca guardada, pero no hay ningún tramo del baremo para esa marca.';

        return redirect()->route('marcas.index')->with('exito', $mensaje);
    }

    // BORRAR UNA MARCA (por si se ha equivocado al escribirla)
    public function destroy(Request $request, Marca $marca)
    {
        abort_if($marca->user_id !== $request->user()->id, 403, 'Esta marca no es tuya.');

        $marca->delete();

        return redirect()->route('marcas.index')->with('exito', 'Marca eliminada.');
    }

    // Convierte "2:50" en 170 segundos y "2,20" en 2.20; lo demás lo deja igual
    private function convertirValor($valor)
    {
        if (! is_string($valor)) {
            return $valor;
        }

        $valor = trim(str_replace(',', '.', $valor));

        if (preg_match('/^(\d+):(\d{1,2}(?:\.\d+)?)$/', $valor, $partes)) {
            return (int) $partes[1] * 60 + (float) $partes[2];
        }

        return $valor;
    }
}