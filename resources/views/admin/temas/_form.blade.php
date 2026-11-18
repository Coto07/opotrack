<div class="row">
    <div class="col-md-3 mb-3">
        <label for="numero" class="form-label">Número</label>
        <input type="number" id="numero" name="numero" min="1"
               class="form-control @error('numero') is-invalid @enderror"
               value="{{ old('numero', $tema->numero) }}">
        @error('numero') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-9 mb-3">
        <label for="tipo" class="form-label">Tipo</label>
        <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
            <option value="">-- Elige uno --</option>
            <option value="general" @selected(old('tipo', $tema->tipo) === 'general')>General</option>
            <option value="especifico" @selected(old('tipo', $tema->tipo) === 'especifico')>Específico</option>
        </select>
        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="titulo" class="form-label">Título</label>
    <input type="text" id="titulo" name="titulo" maxlength="255"
           class="form-control @error('titulo') is-invalid @enderror"
           value="{{ old('titulo', $tema->titulo) }}">
    @error('titulo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="descripcion" class="form-label">Descripción <span class="text-muted">(opcional)</span></label>
    <textarea id="descripcion" name="descripcion" rows="4"
              class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $tema->descripcion) }}</textarea>
    @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>