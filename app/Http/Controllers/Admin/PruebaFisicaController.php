<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PruebaFisica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PruebaFisicaController extends Controller
{
    private array $mensajes = [
        'nombre.required' => 'El nombre de la prueba es obligatorio',
        'nombre.max' => 'El nombre no puede superar los 100 caracteres',
        'nombre.unique' => 'Ya existe una prueba con ese nombre',
        'unidad.required' => 'Elige la unidad de medida',
        'unidad.in' => 'La unidad no es válida',
        'mayor_es_mejor.required' => 'Indica si es mejor una marca alta o baja',
        'mayor_es_mejor.boolean' => 'El valor no es válido',
    ];

    // Listado
    public function index() {
        $pruebas = PruebaFisica::withCount('baremos')->orderBy('nombre')->get();

        return view('admin.pruebas.index', compact('pruebas'));
    }

    // Formulario de crear
    public function create()
    {
        return view('admin.pruebas.create', ['prueba' => new PruebaFisica(['mayor_es_mejor' => true])]);
    }

    // Guardar
    public function store(Request $request)
    {
        $prueba = PruebaFisica::create($this->validar($request));

        return redirect()->route('admin.pruebas-fisicas.show', $prueba)
        ->with('exito', 'Prueba creada. Ahora puedes añadir sus baremos.');
    }

    // Ver una prueba con sus baremos
    public function show(PruebaFisica $prueba)
    {
        // Se separan los tramos de hombres y de mujeres, del 10 al 0
        $baremos = $prueba->baremos()
            ->orderByDesc('puntuacion')
            ->get()
            ->groupBy('sexo');

        return view('admin.pruebas.show', compact('prueba', 'baremos'));
    }

    // Formulario de editar
    public function edit(PruebaFisica $prueba)
    {
        return view('admin.pruebas.edit', compact('prueba'));
    }

    // Guardar cambios
    public function update(Request $request, PruebaFisica $prueba)
    {
        $prueba->update($this->validar($request, $prueba));

        return redirect()->route('admin.pruebas-fisicas.index')
            ->with('exito', 'Prueba actualizada correctamente.');
    }

    // Borrar
    public function destroy(PruebaFisica $prueba)
    {
        // Si algún opositor ya ha registrado marcas, no se borra
        if ($prueba->marcas()->exists()) {
            return redirect()->route('admin.pruebas-fisicas.index')
                ->with('error', 'No se puede eliminar una prueba que ya tiene marcas registradas por opositores.');
        }

        $prueba->delete(); // sus baremos se borran solos (cascade)

        return redirect()->route('admin.pruebas-fisicas.index')
            ->with('exito', 'Prueba eliminada correctamente.');
    }

    // Validación común para crear y editar
    private function validar(Request $request, ?PruebaFisica $prueba = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('pruebas_fisicas', 'nombre')->ignore($prueba?->id)],
            'unidad' => ['required', Rule::in(['segundos', 'metros', 'repeticiones'])],
            'mayor_es_mejor' => ['required', 'boolean'],
        ], $this->mensajes);
    }
}