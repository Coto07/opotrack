@extends('layouts.app')

@section('titulo', 'Nuevo test · OpoTrack')

@section('contenido')
<div class="card mx-auto shadow-sm" style="max-width: 560px;">
    <div class="card-body p-4">
        <h1 class="h4 mb-4">Nuevo test</h1>

        <form method="POST" action="{{ route('tests.store') }}" id="form-nuevo">
            @csrf

            {{-- Tipo de test --}}
            <div class="mb-3">
                <div class="btn-group w-100" role="group">
                    @foreach (['tema' => 'Por tema', 'simulacro' => 'Simulacro', 'repaso' => 'Repaso de fallos'] as $valor => $texto)
                        <input type="radio" class="btn-check" name="tipo" id="tipo-{{ $valor }}" value="{{ $valor }}"
                               @checked(old('tipo', 'tema') === $valor)>
                        <label class="btn btn-outline-dark" for="tipo-{{ $valor }}">{{ $texto }}</label>
                    @endforeach
                </div>
                @error('tipo') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Explicación de cada tipo (se enseña solo la del tipo elegido) --}}
            <p class="small text-muted" data-tipo="simulacro">
                Preguntas al azar de todos los temas ({{ $totalPreguntas }} en total), como en el examen.
            </p>
            <p class="small text-muted" data-tipo="repaso">
                Preguntas que has fallado y todavía no has vuelto a acertar.
                Tienes <strong>{{ $numFalladas }}</strong> pendientes.
            </p>

            {{-- Tema (solo para "Por tema") --}}
            <div class="mb-3" data-tipo="tema">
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
    </div>
</div>

<script>
// Enseña u oculta las partes del formulario según el tipo de test elegido
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-nuevo');

    function actualizar() {
        const tipo = form.querySelector('input[name=tipo]:checked').value;
        form.querySelectorAll('[data-tipo]').forEach(el => {
            el.classList.toggle('d-none', el.dataset.tipo !== tipo);
        });
    }

    form.addEventListener('change', actualizar);
    actualizar();
});
</script>
@endsection