<?php

namespace App\Http\Controllers;

use App\Models\SesionEstudio;
use App\Models\Tema;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class CalendarioController extends Controller
{
    private array $mensajes = [
        'tema_id.required' => 'Elige el tema que vas a estudiar.',
        'tema_id.exists' => 'El tema elegido no existe.',
        'tema_id.unique' => 'Ya tienes ese tema planificado ese día.',
        'fecha.required' => 'Elige el día.',
        'fecha.date' => 'La fecha no es válida.',
        'fecha.after_or_equal' => 'No se pueden planificar sesiones en días que ya han pasado.',
    ];

    // VER UNA SEMANA (por defecto, la actual)
    public function index(Request $request)
    {
        $user = $request->user();

        // Lunes de la semana que se quiere ver. Si la fecha de la URL no es válida, la semana actual
        try {
            $lunes = Carbon::parse($request->query('semana', now()))->startOfWeek(Carbon::MONDAY);
        } catch (\Throwable) {
            $lunes = now()->startOfWeek(Carbon::MONDAY);
        }
        $domingo = $lunes->copy()->endOfWeek(Carbon::SUNDAY);

        // Sesiones de esa semana, agrupadas por día ("2026-12-02" => [sesiones])
        $sesiones = $user->sesionesEstudio()
            ->with('tema')
            ->whereBetween('fecha', [$lunes->toDateString(), $domingo->toDateString()])
            ->orderBy('fecha')
            ->orderBy('id')
            ->get();

        $porDia = $sesiones->groupBy(fn ($sesion) => $sesion->fecha->toDateString());

        // Los 7 días de la semana, de lunes a domingo
        $dias = collect(range(0, 6))->map(fn ($i) => $lunes->copy()->addDays($i));

        $temas = Tema::orderBy('tipo')->orderBy('numero')->get();

        $total = $sesiones->count();
        $completadas = $sesiones->where('completada', true)->count();

        return view('calendario.index', compact('lunes', 'domingo', 'dias', 'porDia', 'temas', 'total', 'completadas'));
    }

    // PLANIFICAR UNA SESIÓN
    public function store(Request $request)
    {
        $user = $request->user();

        $datos = $request->validate([
            'tema_id' => [
                'required', 'exists:temas,id',
                // El mismo tema no puede estar dos veces el mismo día para el mismo usuario
                Rule::unique('sesiones_estudio', 'tema_id')
                    ->where(fn ($q) => $q->where('user_id', $user->id)->where('fecha', $request->input('fecha'))),
            ],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
        ], $this->mensajes);

        // Se crea a través de la relación: el user_id lo pone Laravel, no el formulario
        $user->sesionesEstudio()->create($datos);

        return redirect()->route('calendario.index', ['semana' => $datos['fecha']])
            ->with('exito', 'Sesión planificada.');
    }

    // MARCAR / DESMARCAR COMO COMPLETADA
    public function completar(Request $request, SesionEstudio $sesion)
    {
        abort_if($sesion->user_id !== $request->user()->id, 403, 'Esta sesión no es tuya.');

        $sesion->completada = ! $sesion->completada;
        $sesion->save();

        return redirect()->route('calendario.index', ['semana' => $sesion->fecha->toDateString()])
            ->with('exito', $sesion->completada ? 'Sesión completada. ¡Bien!' : 'Sesión marcada como pendiente.');
    }

    // BORRAR UNA SESIÓN
    public function destroy(Request $request, SesionEstudio $sesion)
    {
        abort_if($sesion->user_id !== $request->user()->id, 403, 'Esta sesión no es tuya.');

        $semana = $sesion->fecha->toDateString();
        $sesion->delete();

        return redirect()->route('calendario.index', ['semana' => $semana])
            ->with('exito', 'Sesión eliminada.');
    }
}