@extends('layouts.app')

@section('titulo', 'Resultado · OpoTrack')

@section('contenido')
<div class="mx-auto" style="max-width: 780px;">

    {{-- Resumen --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body text-center p-4">
            <p class="text-muted mb-1">{{ $test->titulo() }}</p>
            <p class="display-4 fw-bold mb-2 {{ $test->nota >= 5 ? 'text-success' : 'text-danger' }}">
                {{ number_format($test->nota, 2, ',', '.') }}
            </p>
            <div class="d-flex justify-content-center gap-4 mb-3">
                <span class="text-success">✔ {{ $test->aciertos }} {{ $test->aciertos === 1 ? 'acierto' : 'aciertos' }}</span>
                <span class="text-danger">✘ {{ $test->fallos }} {{ $test->fallos === 1 ? 'fallo' : 'fallos' }}</span>
                <span class="text-muted">— {{ $test->en_blanco }} en blanco</span>
            </div>

            @if ($test->tiempo_segundos !== null)
                <p class="small text-muted mb-3">Tiempo: {{ gmdate('i:s', $test->tiempo_segundos) }}</p>
            @endif

            <div class="d-flex justify-content-center gap-2">
                {{-- Repetir: crea otro test del mismo tema con el mismo nº de preguntas --}}
                <form method="POST" action="{{ route('tests.store') }}">
                    @csrf
                    <input type="hidden" name="tipo" value="{{ $test->tipo }}">
                    @if ($test->tipo === 'tema')
                        <input type="hidden" name="tema_id" value="{{ $test->tema_id }}">
                    @endif
                    <input type="hidden" name="num_preguntas" value="{{ in_array($preguntas->count(), [5, 10, 20]) ? $preguntas->count() : 10 }}">
                    <button type="submit" class="btn btn-dark">Repetir</button>
                </form>
                <a href="{{ route('tests.create') }}" class="btn btn-outline-dark">Otro test</a>
            </div>
        </div>
    </div>

    {{-- Revisión de cada pregunta --}}
    @foreach ($preguntas as $pregunta)
        @php
            $elegida = $pregunta->pivot->opcion_id;
            $estado = $elegida === null ? 'blanco' : ($pregunta->pivot->es_correcta ? 'acierto' : 'fallo');
            $borde = ['acierto' => 'border-success', 'fallo' => 'border-danger', 'blanco' => 'border-secondary'][$estado];
        @endphp

        <div class="card mb-3 {{ $borde }}">
            <div class="card-body">
                @if ($test->tipo !== 'tema')
                    <small class="text-muted d-block mb-1">
                        Tema {{ $pregunta->tema->numero }} ({{ $pregunta->tema->tipo === 'general' ? 'general' : 'específico' }})
                    </small>
                @endif
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <p class="fw-semibold mb-0 me-3">{{ $loop->iteration }}. {{ $pregunta->enunciado }}</p>
                    @if ($estado === 'acierto')
                        <span class="badge text-bg-success">Acierto</span>
                    @elseif ($estado === 'fallo')
                        <span class="badge text-bg-danger">Fallo</span>
                    @else
                        <span class="badge text-bg-secondary">En blanco</span>
                    @endif
                </div>

                @foreach ($pregunta->opciones as $opcion)
                    @php
                        $esLaElegida = $opcion->id === $elegida;
                    @endphp
                    <div class="mb-1
                        {{ $opcion->es_correcta ? 'text-success fw-bold' : '' }}
                        {{ $esLaElegida && ! $opcion->es_correcta ? 'text-danger text-decoration-line-through' : '' }}">
                        {{ chr(65 + $loop->index) }}) {{ $opcion->texto }}
                        @if ($opcion->es_correcta) ✔ @endif
                        @if ($esLaElegida) <small class="fst-italic">(tu respuesta)</small> @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection