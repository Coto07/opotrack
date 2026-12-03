<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Panel del progreso del opositor
    public function index(Request $request)
    {
        $user = $request->user();

        // Resumen (solo cuentan los test terminados, los que tienen nota)
        $resumen = [
            'tests' => $user->tests()->whereNotNull('nota')->count(),
            'media' => $user->tests()->whereNotNull('nota')->avg('nota'),
            'mejor' => $user->tests()->whereNotNull('nota')->max('nota'),
            'pendientes' => $user->preguntasFalladas()->count(),
        ];

        // Gráfica 1: evolución de la nota en los últimos 15 test
        $ultimos = $user->tests()
            ->whereNotNull('nota')
            ->latest()
            ->take(15)
            ->get()
            ->reverse()   // del más antiguo al más nuevo, para que la línea vaya de izquierda a derecha
            ->values();

        $evolucion = [
            'etiquetas' => $ultimos->map(fn ($test) => $test->created_at->format('d/m')),
            'notas' => $ultimos->map(fn ($test) => (float) $test->nota),
        ];

        // Gráfica 2: % de aciertos por tema (de todas las preguntas que le han salido)
        $porTema = DB::table('test_pregunta')
            ->join('tests', 'tests.id', '=', 'test_pregunta.test_id')
            ->join('preguntas', 'preguntas.id', '=', 'test_pregunta.pregunta_id')
            ->join('temas', 'temas.id', '=', 'preguntas.tema_id')
            ->where('tests.user_id', $user->id)
            ->whereNotNull('tests.nota')
            ->groupBy('temas.id', 'temas.tipo', 'temas.numero', 'temas.titulo')
            ->orderBy('temas.tipo')
            ->orderBy('temas.numero')
            ->selectRaw('temas.tipo, temas.numero, temas.titulo, COUNT(*) AS salidas, SUM(test_pregunta.es_correcta) AS aciertos')
            ->get()
            ->map(fn ($fila) => [
                'etiqueta' => ($fila->tipo === 'general' ? 'G' : 'E') . $fila->numero,
                'titulo' => $fila->titulo,
                'porcentaje' => round($fila->aciertos / $fila->salidas * 100),
            ]);

        // Últimos 5 test (también los que están sin terminar)
        $recientes = $user->tests()->with('tema')->latest()->take(5)->get();

        // Progreso del temario (la misma barra que en "Mi temario")
        $temario = $user->resumenTemario();
        
        // Sesiones de estudio planificadas para hoy
        $hoy = $user->sesionesEstudio()->with('tema')->whereDate('fecha', today())->get();
        return view('dashboard', compact('resumen', 'evolucion', 'porTema', 'recientes', 'temario', 'hoy'));
    }
}