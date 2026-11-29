@extends('layouts.app')

@section('titulo', 'Nuevo test · OpoTrack')

@section('contenido')
<div class="card mx-auto shadow-sm" style="max-width: 560px;">
    <div class="card-body p-4">
        <h1 class="h4 mb-4">Test por tema</h1>

        @if ($temas->isEmpty())
            <p class="text-muted mb-0">Todavía no hay temas con preguntas.</p>
        @else
            <form method="POST" action="{{ route('tests.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="tema_id" class="form-label">Tema</label>
                    <select id="tema_id" name="tema_id" class="form-select @error('tema_id') is-invalid @enderror">
                        <option value="">-- Elige un tema --</option>
                        @foreach (['general' => 'Temario general', 'especifico' => 'Temario específico'] as $tipo => $etiqueta)
                            <optgroup label="{{ $etiqueta }}">
                                @foreach ($temas->where('tipo', $tipo) as $tema)
                                    <option value="{{ $tema->id }}" @selected(old('tema_id') == $tema->id)>
                                        Tema {{ $tema->numero }}: {{ $tema->titulo }} ({{ $tema->preguntas_count }} preguntas)
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('tema_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label d-block">Número de preguntas</label>
                    @foreach ([5, 10, 20] as $n)
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="num_preguntas" id="n{{ $n }}" value="{{ $n }}"
                                   @checked(old('num_preguntas', 10) == $n)>
                            <label class="form-check-label" for="n{{ $n }}">{{ $n }}</label>
                        </div>
                    @endforeach
                    @error('num_preguntas') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <p class="small text-muted">
    Tienes 1 minuto por pregunta. Cada acierto suma 1 punto y cada fallo resta 0,5. Las preguntas en blanco no restan.
                </p>

                <button type="submit" class="btn btn-dark w-100">Empezar test</button>
            </form>
        @endif
    </div>
</div>
@endsection