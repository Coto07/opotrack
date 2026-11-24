@extends('layouts.app')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-1">
    <h1 class="h3 mb-0">{{ $prueba->nombre }}</h1>
    <div>
        <a href="{{ route('admin.pruebas-fisicas.edit', $prueba) }}" class="btn btn-outline-primary">Editar prueba</a>
        <a href="{{ route('admin.pruebas-fisicas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
<p class="text-muted mb-4">
    Unidad: {{ $prueba->unidad }} ·
    {{ $prueba->mayor_es_mejor ? 'cuanto más, mejor' : 'cuanto menos, mejor' }}
</p>

<div class="row g-4">
    @foreach (['hombre' => 'Hombres', 'mujer' => 'Mujeres'] as $sexo => $titulo)
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold">{{ $titulo }}</span>
                    <a href="{{ route('admin.pruebas-fisicas.baremos.create', [$prueba, 'sexo' => $sexo]) }}"
                       class="btn btn-sm btn-primary">+ Añadir tramo</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Puntos</th>
                                <th>Desde</th>
                                <th>Hasta</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($baremos->get($sexo, collect()) as $baremo)
                                <tr>
                                    <td class="text-center fw-bold">{{ $baremo->puntuacion + 0 }}</td>
                                    <td>{{ $prueba->formatearMarca($baremo->marca_min) }}</td>
                                    <td>{{ $prueba->formatearMarca($baremo->marca_max) }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('admin.baremos.edit', $baremo) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                                        <form action="{{ route('admin.baremos.destroy', $baremo) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Seguro que quieres eliminar este tramo?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Sin tramos todavía.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection