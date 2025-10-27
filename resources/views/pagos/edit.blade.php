@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="text-warning mb-3"> Editar Pago</h3>

    <form action="{{ route('pagos.update', $pago->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="usuario_id" class="form-label">Empleado / Técnico</label>
            <select name="usuario_id" id="usuario_id" class="form-select" required>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" {{ $pago->usuario_id == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->nombre }} ({{ $usuario->rol }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="monto" class="form-label">Monto ($)</label>
            <input type="number" step="0.01" name="monto" id="monto" value="{{ $pago->monto }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="fecha_pago" class="form-label">Fecha de Pago</label>
            <input type="date" name="fecha_pago" id="fecha_pago" value="{{ $pago->fecha_pago }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="metodo" class="form-label">Método de Pago</label>
            <input type="text" name="metodo" id="metodo" value="{{ $pago->metodo }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" rows="3">{{ $pago->descripcion }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning"> Actualizar</button>
        <a href="{{ route('pagos.index') }}" class="btn btn-secondary"> Volver</a>
    </form>
</div>
@endsection
