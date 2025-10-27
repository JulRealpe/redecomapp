<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Asistencia | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Redecom Ingeniería SAS</a>
        <a href="{{ route('asistencias.index') }}" class="btn btn-light btn-sm"> Volver</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-3"> Editar Asistencia</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('asistencias.update', $asistencia->id) }}" method="POST" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="usuario_id" class="form-label">👷 Técnico</label>
            <select name="usuario_id" id="usuario_id" class="form-select" required>
                @foreach($tecnicos as $tecnico)
                    <option value="{{ $tecnico->id }}" {{ $asistencia->usuario_id == $tecnico->id ? 'selected' : '' }}>
                        {{ $tecnico->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="orden_id" class="form-label"> Orden de Servicio</label>
            <select name="orden_id" id="orden_id" class="form-select" required>
                @foreach($ordenes as $orden)
                    <option value="{{ $orden->id }}" {{ $asistencia->orden_id == $orden->id ? 'selected' : '' }}>
                        {{ $orden->proyecto }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha" class="form-label"> Fecha</label>
            <input type="date" name="fecha" id="fecha" class="form-control" value="{{ $asistencia->fecha }}" required>
        </div>

        <div class="mb-3">
            <label for="horas_trabajadas" class="form-label"> Horas trabajadas</label>
            <input type="number" step="0.1" name="horas_trabajadas" id="horas_trabajadas" class="form-control" value="{{ $asistencia->horas_trabajadas }}" required>
        </div>

        <div class="mb-3">
            <label for="observaciones" class="form-label"> Observaciones</label>
            <textarea name="observaciones" id="observaciones" rows="3" class="form-control">{{ $asistencia->observaciones }}</textarea>
        </div>

        <button type="submit" class="btn btn-success w-100"> Actualizar Asistencia</button>
    </form>
</div>

</body>
</html>
