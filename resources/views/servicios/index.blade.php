@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Listado de Servicios</h2>
    <a href="{{ route('servicios.create') }}" class="btn btn-primary">+ Nuevo Servicio</a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Duración (min)</th>
                    <th>Estado</th>
                    <th>Usuario</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($servicios as $servicio)
                    <tr>
                        <td>{{ $servicio->id }}</td>
                        <td class="fw-bold">{{ $servicio->nombre }}</td>
                        <td>{{ $servicio->descripcion ?? 'Sin descripción' }}</td>
                        <td>${{ number_format($servicio->precio, 2) }}</td>
                        <td>{{ $servicio->duracion_estimada }} min</td>
                        <td>
                            <span class="badge bg-{{ $servicio->estado == 'Activo' ? 'success' : 'secondary' }}">
                                {{ $servicio->estado }}
                            </span>
                        </td>
                        <td>{{ $servicio->user->name ?? 'N/A' }}</td>
                        <td class="text-center">
                            <a href="{{ route('servicios.edit', $servicio->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('servicios.destroy', $servicio->id) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este servicio?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No hay servicios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection