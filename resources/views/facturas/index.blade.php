@extends('layout')

@section('title', 'Facturas POS - Storehouse')

@section('content')
<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon text-dark" style="width:48px;height:48px;font-size:1.4rem;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(29,78,216,.12);color:var(--accent);">
            <i class="bi bi-receipt"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Módulo de Facturas POS</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Consulta, genera y anula las facturas del sistema de ventas</p>
        </div>
    </div>

    {{-- Escáner de código de barras para buscar factura --}}
    <div class="card p-3 mb-3" style="background:rgba(29,78,216,.06);border:1px solid rgba(29,78,216,.15);">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:24px;line-height:1;">&#x1F4D6;</div>
            <div style="flex:1;">
                <label for="scanFactura" class="form-label fw-bold mb-1" style="font-size:13px;">
                    Escanear c&oacute;digo de barras de factura
                </label>
                <input type="text" id="scanFactura" class="form-control form-control-lg"
                       placeholder="Escanea o escribe el c&oacute;digo de la factura (ej: FAC-000001)"
                       autofocus
                       style="font-family:'Courier New',monospace;font-weight:700;letter-spacing:1px;font-size:16px;">
            </div>
        </div>
    </div>

    {{-- Modal para resultado de escaneo --}}
    <div class="modal fade" id="modalFacturaScan" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.25);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-upc-scan me-2"></i>Factura encontrada</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalScanBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status"></div>
                        <p class="mt-2 text-secondary">Buscando factura...</p>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0" id="modalScanFooter" style="display:none;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <a href="#" id="btnVerFactura" class="btn text-white fw-bold" style="background:var(--accent);border:none;">
                        <i class="bi bi-eye me-1"></i>Ver m&aacute;s
                    </a>
                    <button type="button" id="btnImprimirModalScan" class="btn btn-outline-dark fw-bold" onclick="">
                        <i class="bi bi-printer me-1"></i>Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Listado de Facturas -->
    <div class="card p-4">
        <h4 class="fw-bold mb-3" style="font-size:1.1rem;"><i class="bi bi-clock-history me-2"></i>Facturas Emitidas</h4>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Cliente</th>
                        <th>Venta Ref.</th>
                        <th>Fecha Emisión</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Productos Detalle</th>
                        <th style="width: 200px;">Acción / Nota Crédito</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facturas as $factura)
                        <tr style="{{ $factura->estado === 'anulada' ? 'opacity: 0.65;' : '' }}">
                            <td>
                                <a href="{{ route('facturas.show', $factura->id) }}" class="fw-bold text-decoration-none" style="color: var(--accent);">
                                    {{ $factura->numero_factura }}
                                </a>
                                <div class="mt-1">
                                    <button type="button" 
                                            onclick="imprimirFacturaDirecto('{{ route('facturas.show', $factura->id) }}')" 
                                            class="btn btn-outline-secondary btn-sm py-0 px-2" 
                                            style="font-size:10px;">
                                        <i class="bi bi-printer me-1"></i>Imprimir
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $factura->customer?->name ?? 'Sin cliente' }}</div>
                                @if($factura->customer?->document)
                                    <small class="text-muted d-block" style="font-size: 11px;">CC: {{ $factura->customer->document }}</small>
                                @endif
                            </td>
                            <td>
                                <small class="text-secondary fw-semibold">{{ $factura->venta?->numero_venta }}</small>
                            </td>
                            <td>
                                <div>{{ $factura->fecha_emision->format('d/m/Y') }}</div>
                                @if($factura->fecha_anulacion)
                                    <small class="text-danger d-block" style="font-size: 11px;">Anulada: {{ $factura->fecha_anulacion->format('d/m/Y') }}</small>
                                @endif
                            </td>
                            <td>
                                <strong>${{ number_format($factura->total, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                @if($factura->estado === 'emitida')
                                    <span class="badge text-success py-1.5 px-3 rounded-pill" style="background-color: rgba(34, 197, 94, 0.15); font-weight: 700;">Emitida</span>
                                @else
                                    <span class="badge text-danger py-1.5 px-3 rounded-pill" style="background-color: rgba(239, 68, 68, 0.15); font-weight: 700;">Anulada</span>
                                @endif
                            </td>
                            <td>
                                <div style="max-height: 100px; overflow-y: auto; font-size: 12px; line-height: 1.4;">
                                    @foreach($factura->detalles as $detalle)
                                        <div class="mb-1 text-secondary">
                                            <span class="fw-semibold text-dark">{{ $detalle->product?->name }}</span> 
                                            x{{ $detalle->cantidad }} 
                                            - <span class="fw-semibold">${{ number_format($detalle->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                @if($factura->estado === 'emitida')
                                    <form 
                                        method="POST" 
                                        action="{{ route('facturas.anular', $factura->id) }}"
                                        onsubmit="return confirm('¿Seguro que deseas anular esta factura? Se generará una nota crédito y se reintegrará el inventario.')"
                                        class="d-flex flex-column gap-1"
                                    >
                                        @csrf
                                        @method('PUT')
                                        <textarea 
                                            name="motivo_anulacion" 
                                            rows="1" 
                                            class="form-control form-control-sm" 
                                            placeholder="Motivo de anulación" 
                                            required
                                            style="font-size: 11px; min-width: 140px; padding: 4px 6px;"
                                        ></textarea>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1">
                                            <i class="bi bi-slash-circle me-1"></i>Anular factura
                                        </button>
                                    </form>
                                @else
                                    <div class="text-danger fw-bold" style="font-size: 12px;">
                                        <i class="bi bi-file-earmark-minus-fill me-1"></i>Nota crédito
                                    </div>
                                    <span class="badge bg-secondary py-1 px-2 mt-1">
                                        {{ $factura->notasCredito->first()?->numero_nota_credito ?? 'NC-Generada' }}
                                    </span>
                                    @if($factura->motivo_anulacion)
                                        <div class="mt-1 text-muted" style="font-size: 11px; max-width: 180px; font-style: italic;">
                                            "{{ $factura->motivo_anulacion }}"
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-secondary">
                                <i class="bi bi-info-circle fs-3 mb-2 d-block opacity-50"></i>
                                No hay facturas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3 d-flex justify-content-center">
            {{ $facturas->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Escáner de código de barras — muestra modal con info de la factura
    (function() {
        var input = document.getElementById('scanFactura');
        if (!input) return;
        var timeout = null;

        function buscarFactura(val) {
            var modal = new bootstrap.Modal(document.getElementById('modalFacturaScan'));

            document.getElementById('modalScanBody').innerHTML =
                '<div class="text-center py-4"><div class="spinner-border text-warning" role="status"></div><p class="mt-2 text-secondary">Buscando factura...</p></div>';
            document.getElementById('modalScanFooter').style.display = 'none';

            modal.show();

            fetch('/facturas/api/' + encodeURIComponent(val))
                .then(function(r) { if (!r.ok) throw new Error('No encontrada'); return r.json(); })
                .then(function(data) {
                    var prods = data.productos.map(function(p) {
                        return '<span class="badge bg-light text-dark me-1 mb-1" style="font-size:11px;">' + p + '</span>';
                    }).join('');

                    document.getElementById('modalScanBody').innerHTML =
                        '<div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:rgba(29,78,216,.08);">' +
                            '<div style="width:50px;height:50px;border-radius:12px;background:rgba(29,78,216,.15);display:flex;align-items:center;justify-content:center;font-size:24px;color:var(--accent);">&#x1F4C4;</div>' +
                            '<div>' +
                                '<div class="fw-bold" style="font-size:16px;letter-spacing:1px;font-family:\'Courier New\',monospace;">' + data.numero_factura + '</div>' +
                                '<span class="badge ' + (data.estado === 'emitida' ? 'bg-success' : 'bg-danger') + ' rounded-pill" style="font-size:10px;">' + data.estado.toUpperCase() + '</span>' +
                            '</div>' +
                        '</div>' +
                        '<div class="row g-2 mb-2" style="font-size:13px;">' +
                            '<div class="col-6"><span class="text-secondary">Fecha</span><br><strong>' + data.fecha_emision + '</strong></div>' +
                            '<div class="col-6"><span class="text-secondary">Hora</span><br><strong>' + data.hora + '</strong></div>' +
                            '<div class="col-6"><span class="text-secondary">Cliente</span><br><strong>' + data.cliente + '</strong></div>' +
                            '<div class="col-6"><span class="text-secondary">M&eacute;todo pago</span><br><strong>' + data.metodo_pago + '</strong></div>' +
                        '</div>' +
                        '<hr class="my-2">' +
                        '<div class="d-flex justify-content-between mb-2">' +
                            '<span class="text-secondary">Art&iacute;culos</span>' +
                            '<strong>' + data.total_items + '</strong>' +
                        '</div>' +
                        '<div class="d-flex justify-content-between mb-2">' +
                            '<span class="text-secondary">Subtotal</span>' +
                            '<strong>$' + data.subtotal + '</strong>' +
                        '</div>' +
                        '<div class="d-flex justify-content-between fw-bold" style="font-size:16px;">' +
                            '<span>TOTAL</span>' +
                            '<span style="color:var(--accent);">$' + data.total + '</span>' +
                        '</div>' +
                        '<hr class="my-2">' +
                        '<div class="mt-2">' + prods + '</div>';

                    document.getElementById('btnVerFactura').href = data.show_url;
                    document.getElementById('btnVerFactura').style.display = '';
                    document.getElementById('btnImprimirModalScan').setAttribute('onclick', 'imprimirFacturaDirecto("' + data.show_url + '")');
                    document.getElementById('btnImprimirModalScan').style.display = '';
                    document.getElementById('modalScanFooter').style.display = '';
                })
                .catch(function() {
                    document.getElementById('modalScanBody').innerHTML =
                        '<div class="text-center py-4">' +
                            '<div style="font-size:40px;margin-bottom:10px;">&#x274C;</div>' +
                            '<h6 class="fw-bold text-danger">Factura no encontrada</h6>' +
                            '<p class="text-secondary" style="font-size:13px;">No se encontr&oacute; ninguna factura con el c&oacute;digo <strong class="text-dark">' + val + '</strong></p>' +
                        '</div>';
                    document.getElementById('modalScanFooter').style.display = '';
                    document.getElementById('btnVerFactura').style.display = 'none';
                    document.getElementById('btnImprimirModalScan').style.display = 'none';
                });
        }

        input.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                var val = input.value.trim().toUpperCase();
                if (val.length >= 4) buscarFactura(val);
            }, 400);
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                clearTimeout(timeout);
                var val = input.value.trim().toUpperCase();
                if (val.length >= 4) buscarFactura(val);
            }
        });
    })();

    // Función para imprimir factura en un iframe oculto sin cambiar de página
    function imprimirFacturaDirecto(url) {
        let existingFrame = document.getElementById('print-invoice-iframe');
        if (existingFrame) {
            existingFrame.remove();
        }
        
        const iframe = document.createElement('iframe');
        iframe.id = 'print-invoice-iframe';
        iframe.style.position = 'fixed';
        iframe.style.right = '0';
        iframe.style.bottom = '0';
        iframe.style.width = '0';
        iframe.style.height = '0';
        iframe.style.border = '0';
        document.body.appendChild(iframe);
        
        // Cargamos la URL con print_direct=1
        iframe.src = url + (url.includes('?') ? '&' : '?') + 'print_direct=1';
        
        iframe.onload = function() {
            setTimeout(function() {
                try {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (e) {
                    console.error("No se pudo imprimir a través del iframe:", e);
                    // Fallback a pestaña nueva en caso de algún bloqueo
                    window.open(url + (url.includes('?') ? '&' : '?') + 'print=1', '_blank');
                }
            }, 300);
        };
    }
</script>
@endpush
