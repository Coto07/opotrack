<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemaController extends Controller
{
    private array $mensajes = [
        'numero.required' => 'El número del tema es obligatorio.',
        'numero.integer' => 'El número debe ser un número entero.',
        'numero.min' => 'El número debe ser mayor que 0.',
        'numero.unique' => 'Ya existe un tema con ese número en ese temario.',
        'titulo.required' => 'El título es obligatorio.',
        'titulo.max' => 'El título no puede superar los 255 caracteres.',
        'tipo.required' => 'Indica si el tema es general o específico.',
        'tipo.in' => 'El tipo de tema no es válido.',
    ];

    //Listado (con filtro por tipo y paginación)
    public function index(Request $request)
{
    $tipo = $request->query('tipo');

    $temas = Tema::query()
    ->when(in_array($tipo, ['general', 'especifico']), fn ($q) => $q->where('tipo', $tipo))
    ->withCount('preguntas')
    ->orderBy('tipo')
    ->orderBy('numero')
    ->paginate(15)
    ->withQueryString();

    return view('admin.temas.index', compact('temas', 'tipo'));
}

//Formulario de Crear
public function create()
{
    return view('admin.temas.create', ['tema' => new Tema()]);
}

//Guardar el nuevo Tema
public function store(Request $request)
{
    $datos = $this->validar($request);
    Tema::create($datos);

    return redirect()->route('admin.temas.index')->with('exito', 'Tema creado correctamente');

}

//Formulario de editar
public function edit(Tema $tema)
{
    return view('admin.temas.edit', compact('tema'));
}

//Guardar los cambios
public function update(Request $request, Tema $tema)
{
    $datos = $this->validar($request, $tema);
    $tema->update($datos);

    return redirect()->route('admin.temas.index')->with('exito', 'Tema actualizado correctamente');

}

//Borrar
public function destroy(Tema $tema)
{
    //No s epuede borrar un tema que tenga preguntas
    if ($tema->preguntas()->exists()) {
        return redirect()->route('admin.temas.index')
    ->with('error', 'No se puede eliminar un tema que tiene preguntas. Elimina antes sus preguntas.');
    }

    $tema->delete();

    return redirect()->route('admin.temas.index')->with('exito', 'Tema eliminado correctamente.');
}

//Validación para crear y editar
private function validar(Request $request, ?Tema $tema = null): array
    {
        return $request->validate([
            'numero' => [
                'required', 'integer', 'min:1',
                // Único por tipo: puede haber un "Tema 3" general y un "Tema 3" específico
                Rule::unique('temas')
                    ->where(fn ($q) => $q->where('tipo', $request->input('tipo')))
                    ->ignore($tema?->id),
            ],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'tipo' => ['required', Rule::in(['general', 'especifico'])],
        ], $this->mensajes);
    }
}
