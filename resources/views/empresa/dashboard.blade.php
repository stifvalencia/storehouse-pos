@extends('layout')

@section('title', 'Dashboard Empresa')

@section('content')
<div class="container-fluid py-2">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-primary);">
                Panel Corporativo
                @if(Auth::user()->company)
                    <span class="text-secondary fs-5">— {{ Auth::user()->company->name }}</span>
                @endif
            </h2>
            <p class="text-secondary mb-0">Gestión de recursos y visualización de inventario. Tienes acceso a productos, categorías, facturas, clientes, proveedores y reportes.</p>
        </div>
        <div class="badge bg-success px-3 py-2 fs-6 rounded-pill shadow-sm">
            <i class="bi bi-building me-1"></i> Empresa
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

        <!-- Suppliers Stat -->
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
    </div>

    <!-- Data Tables Grid -->
    <div class="row g-4 fade-in-up delay-2">
        <!-- Recent Products -->
        <div class="col-12 col-xl-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-box-seam text-primary me-2"></i>Productos</h5>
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
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentInvoices as $invoice)
                                <tr>
                                    <td><span class="fw-bold text-secondary">#{{ $invoice->id }}</span></td>
                                    <td>{{ $invoice->customer }}</td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->date)->format('d/m/Y') }}</td>
                                    <td class="fw-bold text-success">${{ number_format($invoice->price, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">No hay facturas registradas.</td>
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
