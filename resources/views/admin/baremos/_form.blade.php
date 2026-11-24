<div class="row">
    <div class="col-md-6 mb-3">
        <label for="sexo" class="form-label">Sexo</label>
        <select id="sexo" name="sexo" class="form-select @error('sexo') is-invalid @enderror">
            <option value="">-- Elige uno --</option>
            <option value="hombre" @selected(old('sexo', $baremo->sexo) === 'hombre')>Hombres</option>
            <option value="mujer" @selected(old('sexo', $baremo->sexo) === 'mujer')>Mujeres</option>
        </select>
        @error('sexo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="puntuacion" class="form-label">Puntos</label>
        <input type="number" id="puntuacion" name="puntuacion" min="0" max="10" step="any"
               class="form-control @error('puntuacion') is-invalid @enderror"
               value="{{ old('puntuacion', $baremo->puntuacion !== null ? $baremo->puntuacion + 0 : '') }}">
        @error('puntuacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="marca_min" class="form-label">Desde</label>
        <input type="number" id="marca_min" name="marca_min" min="0" step="any"
               class="form-control @error('marca_min') is-invalid @enderror"
               value="{{ old('marca_min', $baremo->marca_min !== null ? $baremo->marca_min + 0 : '') }}">
        @error('marca_min') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="marca_max" class="form-label">Hasta</label>
        <input type="number" id="marca_max" name="marca_max" min="0" step="any"
               class="form-control @error('marca_max') is-invalid @enderror"
               value="{{ old('marca_max', $baremo->marca_max !== null ? $baremo->marca_max + 0 : '') }}">
        @error('marca_max') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-text mb-3">
    Marcas en <strong>{{ $prueba->unidad }}</strong>.
    @if ($prueba->unidad === 'segundos')
        Los tiempos de más de un minuto van en segundos (2:50 = 170).
    @endif
    Para "sin límite" pon 9999.
</div>