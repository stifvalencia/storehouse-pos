@extends('layout')

@section('title', 'Inicio')

@section('content')
@php
    $user = Auth::user();
    $any = fn(string ...$ps) => $user->hasAnyPermission($ps);
    $modulos = [
        ['perm' => 'sales.create',            'route' => 'caja.index',              'icon' => 'cash-stack',            'color' => '#16a34a', 'titulo' => 'Caja POS',            'desc' => 'Realizar ventas y cobros'],
        ['perm' => 'cash_register.open',      'route' => 'apertura-cierre-caja.index','icon' => 'safe2',                 'color' => '#0891b2', 'titulo' => 'Apertura Caja',       'desc' => 'Abrir y cerrar el turno de caja'],
        ['perm' => 'cash_movements.view',     'route' => 'movimientos-caja.index',  'icon' => 'arrow-left-right',       'color' => '#7c3aed', 'titulo' => 'Movimientos',        'desc' => 'Consultar movimientos de caja'],
        ['perm' => 'invoices.view',           'route' => 'facturas.index',          'icon' => 'receipt',                'color' => '#1d4ed8', 'titulo' => 'Facturas POS',       'desc' => 'Consultar e imprimir facturas'],
        ['perm' => 'credit_notes.view',       'route' => 'notas-credito.index',     'icon' => 'file-earmark-minus',     'color' => '#db2777', 'titulo' => 'Notas Crédito',      'desc' => 'Gestionar notas crédito'],
        ['perm' => 'products.view',           'route' => 'products.index',          'icon' => 'box-seam-fill',          'color' => '#ea580c', 'titulo' => 'Productos',          'desc' => 'Inventario, barcodes y etiquetas'],
        ['perm' => 'categories.view',         'route' => 'categories.index',        'icon' => 'tags-fill',              'color' => '#ca8a04', 'titulo' => 'Categorías',         'desc' => 'Clasificar productos'],
        ['perm' => 'customers.view',          'route' => 'customers.index',         'icon' => 'people-fill',            'color' => '#0d9488', 'titulo' => 'Clientes',           'desc' => 'Gestionar clientes'],
        ['perm' => 'suppliers.view',          'route' => 'suppliers.index',         'icon' => 'truck',                  'color' => '#4f46e5', 'titulo' => 'Proveedores',        'desc' => 'Gestionar proveedores'],
        ['perm' => 'invoices.view',           'route' => 'invoices.index',          'icon' => 'receipt-cutoff',         'color' => '#334155', 'titulo' => 'Facturas (Físicas)', 'desc' => 'Facturación física'],
        ['perm' => 'persons.view',            'route' => 'persons.index',           'icon' => 'person-badge-fill',      'color' => '#64748b', 'titulo' => 'Personas',           'desc' => 'Gestionar personas'],
        ['perm' => 'companies.view',          'route' => 'companies.index',         'icon' => 'building',               'color' => '#059669', 'titulo' => 'Empresas',           'desc' => 'Gestionar empresas'],
        ['perm' => 'reports.view',            'route' => 'reports.index',           'icon' => 'bar-chart-line-fill',    'color' => '#b91c1c', 'titulo' => 'Reportes',           'desc' => 'Indicadores y exportación'],
        ['perm' => 'settings.view',           'route' => 'profile.edit',            'icon' => 'gear-fill',              'color' => '#6d28d9', 'titulo' => 'Ajustes',            'desc' => 'Configuración del perfil'],
        ['perm' => 'users.view',              'route' => 'admin.users.index',       'icon' => 'people-fill',            'color' => '#be185d', 'titulo' => 'Usuarios',           'desc' => 'Gestionar usuarios del sistema'],
        ['perm' => 'permissions.matrix',      'route' => 'admin.permissions.matrix','icon' => 'people-gear',            'color' => '#166534', 'titulo' => 'Trabajadores',       'desc' => 'Asignar permisos por usuario'],
    ];
    $visibles = array_values(array_filter($modulos, fn($m) => $user->hasPermission($m['perm'])));
@endphp

<div class="mt-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-4 px-4 d-flex align-items-center gap-3">
            @if($user->photo)
                <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto" style="width:56px;height:56px;border-radius:50%;object-fit:cover;">
            @else
                <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,var(--accent),#1e40af);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.4rem;font-weight:800;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif
            <div>
                <h2 class="fw-bold mb-0">Bienvenido, {{ $user->name }}</h2>
                <p class="text-secondary mb-0" style="font-size:.9rem;">
                    <span class="badge badge-role bg-{{ $user->role_badge }} me-2">{{ $user->role_display }}</span>
                    Estos son los módulos disponibles para tu rol.
                </p>
            </div>
        </div>
    </div>

    @if(empty($visibles))
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <i class="bi bi-shield-lock fs-1 opacity-25 d-block mb-2"></i>
                <p class="text-secondary mb-0">No tienes módulos asignados. Contacta al administrador.</p>
            </div>
        </div>
    @else
    <div class="row g-3">
        @foreach($visibles as $modulo)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route($modulo['route']) }}" class="text-decoration-none d-block h-100">
                <div class="card shadow-sm border-0 h-100 module-card">
                    <div class="card-body p-3 d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="module-icon" style="background:{{ $modulo['color'] }};">
                                <i class="bi bi-{{ $modulo['icon'] }}"></i>
                            </div>
                            <i class="bi bi-arrow-right-short" style="font-size:1.3rem;color:#94a3b8;"></i>
                        </div>
                        <div class="fw-bold" style="font-size:.95rem;">{{ $modulo['titulo'] }}</div>
                        <div class="text-secondary" style="font-size:.78rem;line-height:1.35;">{{ $modulo['desc'] }}</div>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif
</div>

<style>
    .module-card {
        transition: all .18s ease;
        border-radius: 14px;
    }
    .module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15,23,42,.12) !important;
        border-color: var(--accent) !important;
    }
    .module-icon {
        width: 42px; height: 42px;
        border-radius: 11px;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
    }
</style>
@endsection
