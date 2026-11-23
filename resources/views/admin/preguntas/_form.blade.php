@php
    // Opción marcada como correcta: la que venía del formulario (si falló la validación) o la guardada
    $marcada = old('correcta', $correcta === false ? null : $correcta);
    $letras = ['A', 'B', 'C'];
@endphp

<div class="mb-3">
    <label for="tema_id" class="form-label">Tema</label>
    <select id="tema_id" name="tema_id" class="form-select @error('tema_id') is-invalid @enderror">
        <option value="">-- Elige un tema --</option>
        @foreach ($temas as $tema)
            <option value="{{ $tema->id }}" @selected(old('tema_id', $pregunta->tema_id) == $tema->id)>
                {{ $tema->tipo === 'general' ? 'General' : 'Específico' }} · Tema {{ $tema->numero }}: {{ $tema->titulo }}
            </option>
        @endforeach
    </select>
    @error('tema_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="enunciado" class="form-label">Enunciado</label>
    <textarea id="enunciado" name="enunciado" rows="3"
              class="form-control @error('enunciado') is-invalid @enderror">{{ old('enunciado', $pregunta->enunciado) }}</textarea>
    @error('enunciado') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<label class="form-label">Opciones <span class="text-muted">(marca la correcta)</span></label>

@for ($i = 0; $i < 3; $i++)
    <div class="input-group mb-2">
        <div class="input-group-text">
            <input type="radio" name="correcta" value="{{ $i }}" class="form-check-input mt-0"
                   @checked($marcada !== null && (string) $marcada === (string) $i)>
        </div>
        <span class="input-group-text">{{ $letras[$i] }}</span>
        <input type="text" name="opciones[{{ $i }}]" maxlength="255"
               class="form-control @error("opciones.$i") is-invalid @enderror"
               value="{{ old("opciones.$i", $opciones->get($i)?->texto) }}">
        @error("opciones.$i") <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
@endfor

@error('opciones') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
@error('correcta') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

<div class="mb-3"></div>