<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokoKita')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">TOKOKITA</a>
        </div>
    </nav>
    <div class="container mt-4">
        {{-- TODO 1: bagian mana yang menjadi slot konten utama? --}}
        @yield('content')
    </div>
    <footer class="bg-light text-center py-3 mt-auto">
        <small>&copy; {{ date('Y') }} TokoKita - Praktikum Pemrograman Web 2</small>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
