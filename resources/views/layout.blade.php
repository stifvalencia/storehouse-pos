<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Storehouse - Panel de Gestión')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.dashboard-styles')
    @stack('styles')
</head>
<body>
    @auth
        @include('partials.sidebar')
        <div class="main-content">
            @include('partials.topbar')
            <div class="content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="background:rgba(34,197,94,.15);border-color:#22c55e;color:#22c55e;">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background:rgba(239,68,68,.15);border-color:#ef4444;color:#ef4444;">
                        @foreach($errors->all() as $error)<div><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</div>@endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
            
            <!-- Footer -->
            <footer class="bg-light border-top mt-auto py-3">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start">
                            <small class="text-muted">&copy; {{ date('Y') }} Storehouse POS &bull; Sistema de Gestión Comercial</small>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <small class="text-muted">Desarrollado con <i class="bi bi-heart-fill text-danger"></i> para tu negocio</small>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    @else
        <div class="container mt-4">
            @yield('content')
        </div>
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>