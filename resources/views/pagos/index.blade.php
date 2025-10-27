@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="text-primary mb-3"> Gestión de Pagos</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('pagos.create') }}" class="btn btn-success mb-3"> Nuevo Pago</a>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Monto</th>
                <th>Fecha de Pago</th>
                <th>Método</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagos as $pago)
                <tr>
                    <td>{{ $pago->id }}</td>
                    <td>{{ $pago->usuario->nombre ?? 'N/A' }}</td>
                    <td>${{ number_format($pago->monto, 2) }}</td>
                    <td>{{ $pago->fecha_pago }}</td>
                    <td>{{ $pago->metodo }}</td>
                    <td>{{ $pago->descripcion }}</td>
                    <td>
                        <a href="{{ route('pagos.edit', $pago->id) }}" class="btn btn-warning btn-sm"> Editar</a>
                        <form action="{{ route('pagos.destroy', $pago->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar pago?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $pagos->links() }}
</div>
@endsection
