<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <div>
            <h5>Storehouse</h5>
            <small>Sistema de Gestión</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        @php
            $user = Auth::user();
            $any = fn(string ...$ps) => $user->hasAnyPermission($ps);
        @endphp

        <div class="nav-section-title">Principal</div>
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        @if($any('sales.create', 'cash_register.open', 'cash_movements.view', 'invoices.view', 'credit_notes.view'))
        <div class="nav-section-title">Punto de Venta</div>
        @if($user->hasPermission('sales.create'))
        <a href="{{ route('caja.index') }}" class="sidebar-link {{ request()->routeIs('caja.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Caja POS
        </a>
        @endif
        @if($user->hasPermission('cash_register.open'))
        <a href="{{ route('apertura-cierre-caja.index') }}" class="sidebar-link {{ request()->routeIs('apertura-cierre-caja.*') ? 'active' : '' }}">
            <i class="bi bi-safe2"></i> Apertura Caja
        </a>
        @endif
        @if($user->hasPermission('cash_movements.view'))
        <a href="{{ route('movimientos-caja.index') }}" class="sidebar-link {{ request()->routeIs('movimientos-caja.*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Movimientos
        </a>
        @endif
        @if($user->hasPermission('invoices.view'))
        <a href="{{ route('facturas.index') }}" class="sidebar-link {{ request()->routeIs('facturas.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Facturas POS
        </a>
        @endif
        @if($user->hasPermission('credit_notes.view'))
        <a href="{{ route('notas-credito.index') }}" class="sidebar-link {{ request()->routeIs('notas-credito.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-minus"></i> Notas Crédito
        </a>
        @endif
        @endif

        @if($any('products.view', 'categories.view'))
        <div class="nav-section-title">Inventario</div>
        @if($user->hasPermission('products.view'))
        <a href="{{ route('products.index') }}" class="sidebar-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam-fill"></i> Productos
        </a>
        @endif
        @if($user->hasPermission('categories.view'))
        <a href="{{ route('categories.index') }}" class="sidebar-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i> Categorías
        </a>
        @endif
        @endif

        @if($any('customers.view', 'suppliers.view', 'invoices.view'))
        <div class="nav-section-title">Clientes &amp; Ventas</div>
        @if($user->hasPermission('customers.view'))
        <a href="{{ route('customers.index') }}" class="sidebar-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Clientes
        </a>
        @endif
        @if($user->hasPermission('suppliers.view'))
        <a href="{{ route('suppliers.index') }}" class="sidebar-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Proveedores
        </a>
        @endif
        @if($user->hasPermission('invoices.view'))
        <a href="{{ route('invoices.index') }}" class="sidebar-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i> Facturas (Físicas)
        </a>
        @endif
        @endif

        @if($any('persons.view', 'companies.view', 'reports.view', 'settings.view', 'users.view', 'permissions.matrix'))
        <div class="nav-section-title">Administración</div>
        @if($user->hasPermission('persons.view'))
        <a href="{{ route('persons.index') }}" class="sidebar-link {{ request()->routeIs('persons.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Personas
        </a>
        @endif
        @if($user->hasPermission('companies.view'))
        <a href="{{ route('companies.index') }}" class="sidebar-link {{ request()->routeIs('companies.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Empresas
        </a>
        @endif
        @if($user->hasPermission('reports.view'))
        <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Reportes
        </a>
        @endif
        @if($user->hasPermission('settings.view'))
        <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-gear-fill"></i> Ajustes
        </a>
        @endif
        @if($user->hasPermission('users.view'))
        <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Usuarios
        </a>
        @endif
        @if($user->hasPermission('permissions.matrix'))
        <a href="{{ route('admin.permissions.matrix') }}" class="sidebar-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
            <i class="bi bi-people-gear"></i> Trabajadores
        </a>
        @endif
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            @if(Auth::user()->photo)
                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto" class="sidebar-avatar" style="object-fit: cover;">
            @else
                <div class="sidebar-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            @endif
            <div class="sidebar-user-info">
                <span>{{ Auth::user()->name }}</span>
                <small><span class="badge badge-role bg-{{ Auth::user()->role_badge }}">{{ Auth::user()->role_display }}</span></small>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                @csrf
                <button type="submit" class="btn-icon" title="Cerrar sesión"><i class="bi bi-box-arrow-right"></i></button>
            </form>
        </div>
    </div>
</aside>
