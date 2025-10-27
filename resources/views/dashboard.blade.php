@extends('layouts.app')

@section('content')
<div class="container mt-4">

    {{-- Encabezado con nombre y rol --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">
            Bienvenido, {{ session('nombre') }} ({{ session('rol') }})
        </h2>

    </div>

    {{-- Tarjeta principal --}}
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Redecom Ingeniería SAS</h5>
        </div>

        {{-- Lista de opciones --}}
        <div class="list-group list-group-flush">
            <a href="{{ route('usuarios.index') }}" class="list-group-item list-group-item-action">
                👤 Gestión de Usuarios
            </a>
            <a href="{{ route('materiales.index') }}" class="list-group-item list-group-item-action">
                🧱 Gestión de Materiales
            </a>
            <a href="{{ route('ordenes.index') }}" class="list-group-item list-group-item-action">
                📄 Órdenes de Servicio
            </a>
            <a href="{{ route('asistencias.index') }}" class="list-group-item list-group-item-action">
                ⏱️ Asistencias
            </a>
            <a href="{{ route('pagos.index') }}" class="list-group-item list-group-item-action">
                💰 Pagos
            </a>
        </div>
    </div>
</div>
@endsection
