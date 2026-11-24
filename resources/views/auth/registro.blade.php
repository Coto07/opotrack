@extends('layouts.app')

@section('titulo', 'Registro · OpoTrack')

@section('contenido')
<div class="card auth-card mx-auto shadow-sm">
    <div class="card-body p-4">
        <h1 class="h4 mb-4 text-center">Crear cuenta</h1>

        <form method="POST" action="{{ route('registro') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

             <div class="mb-3">
                <label for="sexo" class="form-label">Sexo</label>
                <select id="sexo" name="sexo" class="form-select @error('sexo') is-invalid @enderror" required>
                    <option value="">-- Elige uno --</option>
                    <option value="hombre" @selected(old('sexo') === 'hombre')>Hombre</option>
                    <option value="mujer" @selected(old('sexo') === 'mujer')>Mujer</option>
                </select>
                <div class="form-text">Se usa para calcular la puntuación de las pruebas físicas.</div>
                @error('sexo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-dark w-100">Registrarme</button>
        </form>

        <p class="text-center mt-3 mb-0">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a>
        </p>
    </div>
</div>
@endsection