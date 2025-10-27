<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Orden de Servicio | Redecom Ingeniería SAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Redecom Ingeniería SAS</a>
        <a href="{{ route('ordenes.index') }}" class="btn btn-light btn-sm"> Volver</a>
    </div>
</nav>

<div class="container mt-4">
    <h3 class="text-primary mb-4"> Editar Orden de Servicio</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

   
    <form action="{{ route('ordenes.update', $orden->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Cliente</label>
                <input type="text" name="cliente" value="{{ old('cliente', $orden->cliente) }}" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Proyecto</label>
                <input type="text" name="proyecto" value="{{ old('proyecto', $orden->proyecto) }}" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Técnico asignado</label>
                <select name="tecnico_id" class="form-select" required>
                    <option value="">Seleccione un técnico</option>
                    @foreach($tecnicos as $tecnico)
                        <option value="{{ $tecnico->id }}" {{ $orden->tecnico_id == $tecnico->id ? 'selected' : '' }}>
                            {{ $tecnico->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Supervisor</label>
                <select name="supervisor_id" class="form-select">
                    <option value="">Seleccione un supervisor</option>
                    @foreach($supervisores as $supervisor)
                        <option value="{{ $supervisor->id }}" {{ $orden->supervisor_id == $supervisor->id ? 'selected' : '' }}>
                            {{ $supervisor->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select" required>
                    <option value="abierta" {{ $orden->estado == 'abierta' ? 'selected' : '' }}>Abierta</option>
                    <option value="en proceso" {{ $orden->estado == 'en proceso' ? 'selected' : '' }}>En proceso</option>
                    <option value="finalizada" {{ $orden->estado == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha Inicio</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $orden->fecha_inicio) }}" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Fecha Fin</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $orden->fecha_fin) }}" class="form-control">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Materiales usados</label>
            <select name="materiales[]" class="form-select" multiple>
                @foreach($materiales as $material)
                    <option value="{{ $material->id }}"
                        {{ $orden->materiales->contains($material->id) ? 'selected' : '' }}>
                        {{ $material->nombre }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Mantén presionada la tecla Ctrl (Windows) o Cmd (Mac) para seleccionar varios.</small>
        </div>

        <button type="submit" class="btn btn-success px-4"> Guardar Cambios</button>
        <a href="{{ route('ordenes.index') }}" class="btn btn-secondary px-4">Cancelar</a>
    </form>
</div>

</body>
</html>
