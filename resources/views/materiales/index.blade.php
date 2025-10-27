<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materiales | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Redecom Ingeniería SAS</a>
        <a href="{{ route('materiales.create') }}" class="btn btn-light btn-sm"> Nuevo Material</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-3">Gestión de Materiales</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            @if($materiales->count() > 0)
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Stock</th>
                            <th>Costo Unitario</th>
                            <th>Estado</th>
                            <th style="width:190px">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($materiales as $material)
                            <tr>
                                <td>{{ $material->id }}</td>
                                <td>{{ $material->nombre }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($material->descripcion, 60) }}</td>
                                <td>{{ $material->stock }}</td>
                                <td>{{ number_format($material->costo_unitario, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $material->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($material->estado) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('materiales.show', $material->id) }}" class="btn btn-sm btn-info">Ver</a>
                                    <a href="{{ route('materiales.edit', $material->id) }}" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="{{ route('materiales.destroy', $material->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Eliminar este material?')">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $materiales->links() }} 
            @else
                <div class="alert alert-info">No hay materiales registrados.</div>
            @endif
        </div>
    </div>
</div>

</body>
</html>
