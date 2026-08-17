@extends('layout')

@section('title', 'Notas de Crédito - Storehouse')

@section('content')
<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon text-dark" style="width:48px;height:48px;font-size:1.4rem;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(239, 68, 68, 0.15);color:var(--danger);">
            <i class="bi bi-file-earmark-minus animate-pulse"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Notas de Crédito</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Consulta los comprobantes de anulación y reintegro de inventario</p>
        </div>
    </div>

    <!-- Listado de Notas Crédito -->
    <div class="card p-4">
        <h4 class="fw-bold mb-3" style="font-size:1.1rem;"><i class="bi bi-clock-history me-2"></i>Historial de Notas de Crédito</h4>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Número NC</th>
                        <th>Factura Anulada</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total Reintegrado</th>
                        <th>Motivo Anulación</th>
                        <th>Productos Reintegrados</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notasCredito as $nota)
                        <tr>
                            <td>
                                <strong class="text-danger">{{ $nota->numero_nota_credito }}</strong>
                            </td>
                            <td>
                                <span class="badge bg-secondary py-1 px-2">
                                    {{ $nota->factura?->numero_factura ?? 'FAC-Anulada' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $nota->factura?->customer?->name ?? 'Sin cliente' }}</div>
                                @if($nota->factura?->customer?->document)
                                    <small class="text-muted d-block" style="font-size: 11px;">CC: {{ $nota->factura->customer->document }}</small>
                                @endif
                            </td>
                            <td>
                                {{ $nota->fecha->format('d/m/Y') }}
                            </td>
                            <td>
                                <strong class="text-danger">${{ number_format($nota->total, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <div class="text-secondary" style="font-size: 12px; max-width: 250px; font-style: italic; line-height: 1.4;">
                                    "{{ $nota->motivo }}"
                                </div>
                            </td>
                            <td>
                                <div style="max-height: 120px; overflow-y: auto; font-size: 12px; line-height: 1.4;">
                                    @foreach($nota->detalles as $detalle)
                                        <div class="mb-1 text-secondary">
                                            <span class="fw-semibold text-dark">{{ $detalle->product?->name }}</span> 
                                            <span class="badge bg-light text-dark border ms-1">x{{ $detalle->cantidad }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-secondary">
                                <i class="bi bi-info-circle fs-3 mb-2 d-block opacity-50"></i>
                                No hay notas de crédito registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
