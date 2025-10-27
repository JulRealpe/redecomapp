@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="text-primary mb-3"> Registro de Asistencias</h3>

    <a href="{{ route('asistencias.create') }}" class="btn btn-primary mb-3"> Nueva Asistencia</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Técnico</th>
                <th>Orden</th>
                <th>Fecha</th>
                <th>Horas</th>
                <th>Observaciones</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias as $asistencia)
            <tr>
                <td>{{ $asistencia->id }}</td>
                <td>{{ $asistencia->usuario->nombre ?? 'N/A' }}</td>
                <td>{{ $asistencia->orden->proyecto ?? 'N/A' }}</td>
                <td>{{ $asistencia->fecha }}</td>
                <td>{{ $asistencia->horas_trabajadas }}</td>
                <td>{{ $asistencia->observaciones }}</td>
                <td>
                    <a href="{{ route('asistencias.edit', $asistencia->id) }}" class="btn btn-warning btn-sm">✏️</a>
                    <form action="{{ route('asistencias.destroy', $asistencia->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar asistencia?')">🗑️</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $asistencias->links() }}
</div>
@endsection
