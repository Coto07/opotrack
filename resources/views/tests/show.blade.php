@extends('layouts.app')

@section('titulo', 'Test · OpoTrack')

@section('contenido')
<div class="mx-auto" style="max-width: 780px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-0">Tema {{ $test->tema->numero }}: {{ $test->tema->titulo }}</h1>
            <small class="text-muted">{{ $preguntas->count() }} preguntas</small>
        </div>
    </div>

    <form method="POST" action="{{ route('tests.corregir', $test) }}"
          onsubmit="return confirm('¿Seguro que quieres terminar el test?');">
        @csrf

        @foreach ($preguntas as $pregunta)
            <div class="card mb-3">
                <div class="card-body">
                    <p class="fw-semibold mb-3">{{ $loop->iteration }}. {{ $pregunta->enunciado }}</p>

                    @foreach ($pregunta->opciones as $opcion)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio"
                                   name="respuestas[{{ $pregunta->id }}]"
                                   id="op{{ $opcion->id }}" value="{{ $opcion->id }}">
                            <label class="form-check-label" for="op{{ $opcion->id }}">
                                {{ chr(65 + $loop->index) }}) {{ $opcion->texto }}
                            </label>
                        </div>
                    @endforeach

                    {{-- "No lo sé": deja la pregunta en blanco (no resta) --}}
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                               name="respuestas[{{ $pregunta->id }}]"
                               id="blanco{{ $pregunta->id }}" value="" checked>
                        <label class="form-check-label text-muted" for="blanco{{ $pregunta->id }}">No lo sé</label>
                    </div>
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn btn-dark w-100 mb-4">Terminar y corregir</button>
    </form>
</div>
@endsection