@extends('layout')

@section('title', 'Dashboard Usuario')

@section('content')
<div class="container-fluid py-2">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4 fade-in-up">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-primary);">Panel de Usuario</h2>
            <p class="text-secondary mb-0">Portal de consulta de Storehouse. Tienes permisos de <strong>Solo Lectura</strong> para explorar el catálogo e inventario.</p>
        </div>
        <div class="badge bg-primary px-3 py-2 fs-6 rounded-pill shadow-sm">
            <i class="bi bi-person-fill me-1"></i> Usuario
        </div>
    </div>

    <!-- Alert / Permissions Info -->
    <div class="alert alert-info border-0 shadow-sm mb-4 fade-in-up delay-1" style="background: rgba(6, 182, 212, 0.1); border-left: 4px solid var(--info) !important; color: #083344;">
        <div class="d-flex">
            <div class="fs-4 me-3">
                <i class="bi bi-info-circle-fill text-info"></i>
            </div>
            <div>
                <h6 class="fw-bold mb-1">Permisos de Visualización Activos</h6>
                <p class="mb-0 text-secondary" style="font-size: 0.9rem;">Puedes buscar, explorar y visualizar detalles de los Productos, Categorías, Facturas y Clientes en el menú lateral. La creación, modificación y eliminación de registros está restringida y solo puede ser gestionada por el Administrador.</p>
            </div>
        </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4 fade-in-up delay-2">
        <!-- Products Stat -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['products'] }}</div>
                        <div class="stat-label">Productos disponibles</div>
                    </div>
                    <div class="stat-icon bg-primary text-white">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Stat -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['categories'] }}</div>
                        <div class="stat-label">Categorías creadas</div>
                    </div>
                    <div class="stat-icon bg-warning text-white">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Stat -->
        <div class="col-12 col-md-4">
            <div class="card stat-card shadow-sm h-100 border-0 glass-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-value">{{ $counts['customers'] }}</div>
                        <div class="stat-label">Clientes en base</div>
                    </div>
                    <div class="stat-icon bg-info text-white">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Catalogue Overview -->
    <div class="row fade-in-up delay-3">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-journal-bookmark-fill text-primary me-2"></i>Catálogo de Productos Recientes</h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-light">Explorar Catálogo Completo</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nombre del Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio de Venta</th>
                                    <th>Unidad</th>
                                    <th>Estado Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProducts as $product)
                                <tr>
                                    <td class="fw-bold">{{ $product->name }}</td>
                                    <td><span class="badge bg-light text-dark">{{ $product->category }}</span></td>
                                    <td class="text-success fw-bold">${{ number_format($product->price, 2) }}</td>
                                    <td><span class="text-secondary">{{ $product->unit_of_measurement }}</span></td>
                                    <td>
                                        @if($product->stock > 5)
                                            <span class="badge bg-success">Disponible ({{ $product->stock }} un.)</span>
                                        @else
                                            <span class="badge bg-danger">Bajo Stock ({{ $product->stock }} un.)</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary">No hay productos en el catálogo actualmente.</td>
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
