<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Material | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Redecom Ingeniería SAS</a>
        <a href="{{ route('materiales.index') }}" class="btn btn-light btn-sm"> Volver</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-3">Detalle del Material</h3>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5>{{ $material->nombre }}</h5>
            <p><strong>Descripción:</strong> {{ $material->descripcion ?? '-' }}</p>
            <p><strong>Stock:</strong> {{ $material->stock }}</p>
            <p><strong>Costo unitario:</strong> {{ number_format($material->costo_unitario, 2, ',', '.') }}</p>
            <p><strong>Estado:</strong>
                <span class="badge {{ $material->estado == 'activo' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($material->estado) }}
                </span>
            </p>

            <a href="{{ route('materiales.edit', $material->id) }}" class="btn btn-warning">Editar</a>
            <a href="{{ route('materiales.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
</div>
</body>
</html>
