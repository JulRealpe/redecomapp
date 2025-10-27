@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="text-success mb-3"> Registrar Pago</h3>

    <form action="{{ route('pagos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="usuario_id" class="form-label">Empleado / Técnico</label>
            <select name="usuario_id" id="usuario_id" class="form-select" required>
                <option value="">Seleccione un usuario</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}">{{ $usuario->nombre }} ({{ $usuario->rol }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="monto" class="form-label">Monto ($)</label>
            <input type="number" step="0.01" name="monto" id="monto" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="fecha_pago" class="form-label">Fecha de Pago</label>
            <input type="date" name="fecha_pago" id="fecha_pago" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="metodo" class="form-label">Método de Pago</label>
            <input type="text" name="metodo" id="metodo" class="form-control" placeholder="Efectivo, transferencia, etc." required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción (opcional)</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">💾 Guardar</button>
        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">↩️ Volver</a>
    </form>
</div>
@endsection
