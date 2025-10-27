@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3 class="text-info mb-3"> Detalle del Pago</h3>

    <div class="card p-3">
        <p><strong>Empleado:</strong> {{ $pago->usuario->nombre ?? 'No asignado' }}</p>
        <p><strong>Monto:</strong> ${{ number_format($pago->monto, 2) }}</p>
        <p><strong>Fecha de Pago:</strong> {{ $pago->fecha_pago }}</p>
        <p><strong>Método:</strong> {{ $pago->metodo }}</p>
        <p><strong>Descripción:</strong> {{ $pago->descripcion ?? 'Sin descripción' }}</p>
    </div>

    <a href="{{ route('pagos.index') }}" class="btn btn-secondary mt-3"> Volver</a>
</div>
@endsection
