@extends('layout')

@section('title', 'Detalle Cliente')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">Detalle Cliente</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center border-end">
                <div class="mb-3">
                    @if($customer->photo)
                        <img src="{{ asset('storage/' . $customer->photo) }}" alt="Foto de {{ $customer->name }}" class="img-fluid rounded shadow-sm" style="max-height: 250px; object-fit: cover;">
                    @else
                        <div class="bg-light text-muted d-flex align-items-center justify-content-center mx-auto rounded shadow-sm" style="width: 150px; height: 150px; font-size: 4rem; font-weight: bold; border: 1px solid #dee2e6;">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </div>
                        <p class="text-muted mt-2 small">Sin foto asignada</p>
                    @endif
                </div>
                <h4 class="fw-bold">{{ $customer->name }}</h4>
                <p class="text-muted">{{ $customer->document_type }}: {{ $customer->document }}</p>
            </div>
            
            <div class="col-md-8 ps-md-4">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Apellido / Nombre</label>
                        <span class="fs-6 fw-bold text-primary">{{ $customer->name }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Tipo de Documento</label>
                        <span class="fs-6">{{ $customer->document_type }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Documento / Identificación</label>
                        <span class="fs-6">{{ $customer->document }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Correo electrónico</label>
                        <span class="fs-6">{{ $customer->email ?? '—' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Teléfono</label>
                        <span class="fs-6">{{ $customer->phone ?? '—' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Dirección</label>
                        <span class="fs-6">{{ $customer->address ?? '—' }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Cupo asignado</label>
                        <span class="fs-6 fw-bold text-success">${{ number_format((float) $customer->quota, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-sm-6">
                        <label class="text-muted small fw-semibold d-block text-uppercase" style="font-size: 11px;">Fecha de Registro</label>
                        <span class="fs-6 text-muted">{{ $customer->created_at ? $customer->created_at->format('d/m/Y h:i A') : '—' }}</span>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex gap-2">
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning"><i class="bi bi-pencil-fill me-1"></i> Editar</a>
                    @endif
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Volver</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection