<?php

namespace App\Http\Controllers;

use App\Models\Tema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TemarioController extends Controller
{
    private const NOMBRES = [
        'pendiente' => 'pendiente',
        'en_estudio' => 'en estudio',
        'dominado' => 'dominado',
    ];

    // PÁGINA "MI TEMARIO"
    public function index(Request $request)
    {
        $user = $request->user();

        $temas = Tema::withCount('preguntas')->orderBy('tipo')->orderBy('numero')->get();

        // [id del tema => estado]. Si un tema no está aquí, es que está pendiente
        $estados = $user->progresoTema()->pluck('estado', 'tema_id');

        $resumen = $user->resumenTemario();

        return view('temario.index', compact('temas', 'estados', 'resumen'));
    }

    // CAMBIAR EL ESTADO DE UN TEMA
    public function update(Request $request, Tema $tema)
    {
        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(self::NOMBRES))],
        ], [
            'estado.required' => 'Elige un estado.',
            'estado.in' => 'El estado no es válido.',
        ]);

        // Si ya tenía estado se actualiza; si no, se crea.
        // Va por la relación del usuario, así que nunca se puede tocar el progreso de otro.
        $request->user()->progresoTema()->updateOrCreate(
            ['tema_id' => $tema->id],
            ['estado' => $datos['estado']]
        );

        return redirect()->route('temario.index')
            ->with('exito', '"' . $tema->titulo . '" marcado como ' . self::NOMBRES[$datos['estado']] . '.');
    }
}