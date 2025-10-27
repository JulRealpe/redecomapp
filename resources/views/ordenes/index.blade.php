<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Órdenes de Servicio | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Redecom Ingeniería SAS</a>
        <a href="{{ route('ordenes.create') }}" class="btn btn-light btn-sm"> Nueva Orden</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-3"> Gestión de Órdenes de Servicio</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($ordenes->isEmpty())
        <div class="alert alert-warning"> No hay órdenes registradas aún.</div>
    @else
        <table class="table table-bordered table-hover shadow-sm align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Proyecto</th>
                    <th>Técnico</th>
                    <th>Supervisor</th>
                    <th>Estado</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ordenes as $orden)
                    <tr>
                        <td>{{ $orden->id }}</td>
                        <td>{{ $orden->cliente }}</td>
                        <td>{{ $orden->proyecto }}</td>
                        <td>{{ $orden->tecnico ? $orden->tecnico->nombre : '—' }}</td>
                        <td>{{ $orden->supervisor ? $orden->supervisor->nombre : '—' }}</td>
                        <td>
                            <span class="badge 
                                @if($orden->estado == 'abierta') bg-success 
                                @elseif($orden->estado == 'en proceso') bg-warning 
                                @else bg-secondary @endif">
                                {{ ucfirst($orden->estado) }}
                            </span>
                        </td>
                        <td>{{ $orden->fecha_inicio }}</td>
                        <td>{{ $orden->fecha_fin ?? '—' }}</td>
                        <td>
                            <a href="{{ route('ordenes.show', $orden->id) }}" class="btn btn-sm btn-info text-white">👁️ Ver</a>
                            <a href="{{ route('ordenes.edit', $orden->id) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('ordenes.destroy', $orden->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta orden?')">🗑️ Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

       
        <div class="d-flex justify-content-center mt-3">
            {{ $ordenes->links() }}
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
