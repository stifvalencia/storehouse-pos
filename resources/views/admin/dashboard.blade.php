@extends('layout')

@section('title', 'Dashboard Administrador')

@section('content')
<div class="container-fluid py-2">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-primary);">Panel de Administración</h2>
            <p class="text-secondary mb-0">Control total del sistema Storehouse. Tienes permisos para crear, editar, eliminar y configurar módulos.</p>
        </div>
        <div class="badge bg-danger px-3 py-2 fs-6 rounded-pill shadow-sm">
            <i class="bi bi-shield-lock-fill me-1"></i> Administrador
        </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4 fade-in-up delay-1">
        <!-- Products Stat -->
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['products'] }}</div>
                        <div class="stat-label">Productos</div>
                    </div>
                    <div class="stat-icon bg-primary text-white">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Stat -->
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['categories'] }}</div>
                        <div class="stat-label">Categorías</div>
                    </div>
                    <div class="stat-icon bg-warning text-white">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoices Stat -->
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['invoices'] }}</div>
                        <div class="stat-label">Facturas</div>
                    </div>
                    <div class="stat-icon bg-success text-white">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Stat -->
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['customers'] }}</div>
                        <div class="stat-label">Clientes</div>
                    </div>
                    <div class="stat-icon bg-info text-white">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second row of stats -->
    <div class="row g-3 mb-4 fade-in-up delay-2">
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['suppliers'] }}</div>
                        <div class="stat-label">Proveedores</div>
                    </div>
                    <div class="stat-icon bg-secondary text-white">
                        <i class="bi bi-truck"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['companies'] }}</div>
                        <div class="stat-label">Empresas</div>
                    </div>
                    <div class="stat-icon bg-dark text-white">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['reports'] }}</div>
                        <div class="stat-label">Reportes</div>
                    </div>
                    <div class="stat-icon bg-danger text-white">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['users'] }}</div>
                        <div class="stat-label">Usuarios</div>
                    </div>
                    <div class="stat-icon bg-primary text-white">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Tables Grid -->
    <div class="row g-4 fade-in-up delay-3">
        <!-- Recent Products -->
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam text-primary me-2"></i>Productos Recientes</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $product)
                                <tr>
                                    <td class="fw-bold">{{ $product->name }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $product->category }}</span></td>
                                    <td class="text-success fw-bold">${{ number_format($product->price, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $product->stock > 5 ? 'success' : 'danger' }}">
                                            {{ $product->stock }} un.
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">No hay productos registrados.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Invoices -->
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-receipt text-success me-2"></i>Facturas Recientes</h5>
                    <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-light">Ver todas</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Fecha</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $invoice)
                                <tr>
                                    <td><span class="fw-bold text-secondary">#{{ $invoice->id }}</span></td>
                                    <td>{{ $invoice->customer }}</td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</td>
                                    <td class="fw-bold text-success">${{ number_format($invoice->price, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $invoice->state === 'active' ? 'success' : 'secondary' }}">
                                            {{ $invoice->state === 'active' ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary">No hay facturas registradas.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
