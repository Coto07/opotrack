<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Baremo;
use App\Models\PruebaFisica;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BaremoController extends Controller
{
    private array $mensajes = [
        'sexo.required' => 'Elige si el tramo es para hombres o para mujeres.',
        'sexo.in' => 'El sexo no es válido.',
        'puntuacion.required' => 'La puntuación es obligatoria.',
        'puntuacion.numeric' => 'La puntuación debe ser un número.',
        'puntuacion.min' => 'La puntuación no puede ser menor que 0.',
        'puntuacion.max' => 'La puntuación no puede ser mayor que 10.',
        'puntuacion.unique' => 'Ya hay un tramo con esa puntuación para ese sexo en esta prueba.',
        'marca_min.required' => 'La marca "desde" es obligatoria.',
        'marca_min.numeric' => 'La marca debe ser un número.',
        'marca_min.min' => 'La marca no puede ser negativa.',
        'marca_max.required' => 'La marca "hasta" es obligatoria.',
        'marca_max.numeric' => 'La marca debe ser un número.',
        'marca_max.gte' => 'La marca "hasta" tiene que ser igual o mayor que la marca "desde".',
    ];

    // Formulario para añadir un tramo (si viene ?sexo=mujer, sale ya elegido)
    public function create(Request $request, PruebaFisica $prueba)
    {
        return view('admin.baremos.create', [
            'prueba' => $prueba,
            'baremo' => new Baremo(['sexo' => $request->query('sexo')]),
        ]);
    }

    // Guardar el tramo
    public function store(Request $request, PruebaFisica $prueba)
    {
        $prueba->baremos()->create($this->validar($request, $prueba));

        return redirect()->route('admin.pruebas-fisicas.show', $prueba)
            ->with('exito', 'Tramo añadido correctamente.');
    }

    // Formulario de editar
    public function edit(Baremo $baremo)
    {
        return view('admin.baremos.edit', [
            'prueba' => $baremo->pruebaFisica,
            'baremo' => $baremo,
        ]);
    }

    // Guardar cambios
    public function update(Request $request, Baremo $baremo)
    {
        $baremo->update($this->validar($request, $baremo->pruebaFisica, $baremo));

        return redirect()->route('admin.pruebas-fisicas.show', $baremo->prueba_fisica_id)
            ->with('exito', 'Tramo actualizado correctamente.');
    }

    // Borrar
    public function destroy(Baremo $baremo)
    {
        $pruebaId = $baremo->prueba_fisica_id;
        $baremo->delete();

        return redirect()->route('admin.pruebas-fisicas.show', $pruebaId)
            ->with('exito', 'Tramo eliminado correctamente.');
    }

    // Validación común para crear y editar
    private function validar(Request $request, PruebaFisica $prueba, ?Baremo $baremo = null): array
    {
        return $request->validate([
            'sexo' => ['required', Rule::in(['hombre', 'mujer'])],
            'puntuacion' => [
                'required', 'numeric', 'min:0', 'max:10',
                // No puede haber dos tramos con la misma puntuación para el mismo sexo en la misma prueba
                Rule::unique('baremos')
                    ->where(fn ($q) => $q->where('prueba_fisica_id', $prueba->id)
                    ->where('sexo', $request->input('sexo')))
                    ->ignore($baremo?->id),
            ],
            'marca_min' => ['required', 'numeric', 'min:0'],
            'marca_max' => ['required', 'numeric', 'gte:marca_min'],
        ], $this->mensajes);
    }
}