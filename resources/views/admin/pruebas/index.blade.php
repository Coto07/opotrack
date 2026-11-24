@extends('layouts.app')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Pruebas físicas</h1>
    <a href="{{ route('admin.pruebas-fisicas.create') }}" class="btn btn-primary">+ Nueva prueba</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Prueba</th>
                    <th>Unidad</th>
                    <th>Mejor marca</th>
                    <th class="text-center">Tramos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pruebas as $prueba)
                    <tr>
                        <td>{{ $prueba->nombre }}</td>
                        <td>{{ ucfirst($prueba->unidad) }}</td>
                        <td>{{ $prueba->mayor_es_mejor ? 'Cuanto más, mejor' : 'Cuanto menos, mejor' }}</td>
                        <td class="text-center">{{ $prueba->baremos_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pruebas-fisicas.show', $prueba) }}" class="btn btn-sm btn-outline-secondary">Baremos</a>
                            <a href="{{ route('admin.pruebas-fisicas.edit', $prueba) }}" class="btn btn-sm btn-outline-primary">Editar</a>

                            <form action="{{ route('admin.pruebas-fisicas.destroy', $prueba) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar esta prueba y todos sus baremos?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No hay pruebas físicas todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection