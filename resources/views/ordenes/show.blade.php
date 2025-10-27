<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Orden de Servicio | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Redecom Ingeniería SAS</a>
        <a href="{{ route('ordenes.index') }}" class="btn btn-light btn-sm">⬅ Volver</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-4">Detalle de la Orden de Servicio</h3>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <strong>Orden #{{ $orden->id }}</strong>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p><strong>Código:</strong> {{ $orden->codigo ?? '—' }}</p>
                    <p><strong>Cliente:</strong> {{ $orden->cliente }}</p>
                    <p><strong>Proyecto:</strong> {{ $orden->proyecto ?? '—' }}</p>
                    <p><strong>Descripción del trabajo:</strong> {{ $orden->descripcion ?? '—' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Técnico Asignado:</strong> {{ $orden->tecnico ? $orden->tecnico->nombre : '—' }}</p>
                    <p><strong>Supervisor:</strong> {{ $orden->supervisor ? $orden->supervisor->nombre : '—' }}</p>
                    <p><strong>Estado:</strong> 
                        <span class="badge 
                            @if($orden->estado == 'abierta') bg-success 
                            @elseif($orden->estado == 'en proceso') bg-warning text-dark
                            @else bg-secondary @endif">
                            {{ ucfirst($orden->estado) }}
                        </span>
                    </p>
                    <p><strong>Fecha Inicio:</strong> {{ $orden->fecha_inicio ?? '—' }}</p>
                    <p><strong>Fecha Fin:</strong> {{ $orden->fecha_fin ?? '—' }}</p>
                </div>
            </div>

            <hr>

            <h5 class="text-primary">Materiales utilizados</h5>
            @if($orden->materiales && $orden->materiales->count() > 0)
                <ul>
                    @foreach($orden->materiales as $material)
                        <li>{{ $material->nombre }} (Stock: {{ $material->stock }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No se han asociado materiales a esta orden.</p>
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        <a href="{{ route('ordenes.edit', $orden->id) }}" class="btn btn-warning me-2"> Editar</a>
        <form action="{{ route('ordenes.destroy', $orden->id) }}" method="POST" onsubmit="return confirm('¿Deseas eliminar esta orden?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger"> Eliminar</button>
        </form>
    </div>
</div>

</body>
</html>
