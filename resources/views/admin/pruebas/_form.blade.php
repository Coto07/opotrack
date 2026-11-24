<div class="mb-3">
    <label for="nombre" class="form-label">Nombre de la prueba</label>
    <input type="text" id="nombre" name="nombre" maxlength="100"
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $prueba->nombre) }}">
    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="unidad" class="form-label">Unidad</label>
        <select id="unidad" name="unidad" class="form-select @error('unidad') is-invalid @enderror">
            <option value="">-- Elige una --</option>
            <option value="segundos" @selected(old('unidad', $prueba->unidad) === 'segundos')>Segundos</option>
            <option value="metros" @selected(old('unidad', $prueba->unidad) === 'metros')>Metros</option>
            <option value="repeticiones" @selected(old('unidad', $prueba->unidad) === 'repeticiones')>Repeticiones</option>
        </select>
        @error('unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="mayor_es_mejor" class="form-label">Mejor marca</label>
        <select id="mayor_es_mejor" name="mayor_es_mejor" class="form-select @error('mayor_es_mejor') is-invalid @enderror">
            <option value="1" @selected((string) old('mayor_es_mejor', (int) $prueba->mayor_es_mejor) === '1')>Cuanto más, mejor (saltos, lanzamientos...)</option>
            <option value="0" @selected((string) old('mayor_es_mejor', (int) $prueba->mayor_es_mejor) === '0')>Cuanto menos, mejor (carreras, natación...)</option>
        </select>
        @error('mayor_es_mejor') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>