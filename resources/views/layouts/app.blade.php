<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redecom Ingeniería SAS</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Estilos personalizados --}}
    <style>
        body {
            background-color: #f8f9fa;
        }
        nav.navbar {
            background-color: #007bff;
        }
        nav.navbar .navbar-brand, nav.navbar a {
            color: white !important;
        }
        .container {
            margin-top: 40px;
        }
    </style>
</head>
<body>

    {{-- Barra de navegación superior --}}
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Redecom Ingeniería SAS</a>

            <div class="ms-auto">
                @if(session('usuario_id'))
                    <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
                @endif
            </div>
        </div>
    </nav>

    {{-- Contenido dinámico --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- Scripts Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
