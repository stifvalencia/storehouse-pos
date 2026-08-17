<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket {{ $factura->numero_factura }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #e2e8f0;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: #111;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 32px 14px 80px;
        }

        .screen-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }
        .s-btn {
            padding: 10px 22px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .s-btn-back  { background: #fff; color: #374151; border: 1px solid #d1d5db; }
        .s-btn-print { background: #1d4ed8; color: #fff; }
        .s-btn-print:hover { background: #1e40af; }

        .ticket {
            background: #fff;
            width: 300px;
            padding: 18px 14px 22px;
            border-radius: 4px;
            box-shadow: 0 6px 30px rgba(0,0,0,.18);
            position: relative;
        }
        .ticket::before, .ticket::after {
            content: '';
            display: block;
            height: 5px;
            background: repeating-linear-gradient(90deg, #fff 0 7px, #e2e8f0 7px 9px);
        }
        .ticket::before { margin: -16px -12px 14px; border-radius: 4px 4px 0 0; }
        .ticket::after  { margin: 14px -12px -20px; border-radius: 0 0 4px 4px; }

        .tc { text-align: center; }
        .tr { text-align: right; }
        .tl { text-align: left; }

        .sep-db { border: none; border-top: 1px dashed #999; margin: 6px 0; }
        .sep-dk { border: none; border-top: 2px solid #111; margin: 8px 0; }
        .sep-eq { border: none; border-top: 3px double #222; margin: 8px 0; }
        .sep-dt { border: none; border-top: 1px dotted #aaa; margin: 5px 0; }
        .sep-thin { border: none; border-top: 1px solid #ddd; margin: 4px 0; }

        .tk-logo {
            max-height: 70px; max-width: 140px;
            object-fit: contain; margin-bottom: 4px;
        }
        .tk-store-name {
            font-size: 26px; font-weight: 900;
            letter-spacing: 4px; line-height: 1.2; margin-bottom: 2px;
        }
        .tk-tagline {
            font-size: 10px; font-weight: 700; color: #444;
            letter-spacing: 2px; margin-bottom: 2px;
        }
        .tk-company-info {
            font-size: 11px; font-weight: 700; color: #333; line-height: 1.6;
        }
        .tk-company-info strong { font-weight: 900; font-size: 11px; }

        .tk-invoice-type {
            font-size: 10px; font-weight: 900; color: #555;
            letter-spacing: 2px; text-transform: uppercase;
            margin-bottom: 2px;
        }
        .tk-invoice-num {
            font-size: 18px; font-weight: 900;
            letter-spacing: 2px; line-height: 1.3; margin: 0 0 2px;
        }
        .tk-estado {
            display: inline-block;
            font-size: 10px; font-weight: 900;
            padding: 3px 10px;
            border-radius: 12px;
            letter-spacing: 1px;
        }
        .tk-estado.emitida { background: #22c55e; color: #fff; }
        .tk-estado.anulada { background: #ef4444; color: #fff; }
        .tk-resolucion {
            font-size: 9px; font-weight: 700; color: #555;
            letter-spacing: 0.3px; margin-top: 3px;
        }

        .tk-row {
            display: flex; justify-content: space-between;
            align-items: baseline;
            line-height: 2; font-size: 13px;
            padding: 1px 0;
        }
        .tk-row .lbl { font-weight: 800; color: #333; white-space: nowrap; }
        .tk-row .val { font-weight: 900; text-align: right; word-break: break-word; max-width: 62%; }

        .prod-header {
            display: flex; justify-content: space-between;
            font-size: 12px; font-weight: 900;
            letter-spacing: 1px; text-transform: uppercase;
            color: #111;
            padding: 3px 0 3px;
            border-bottom: 2px solid #111;
            margin-bottom: 4px;
        }

        .prod-item {
            margin-bottom: 6px;
            border-bottom: 1px dotted #ddd;
            padding-bottom: 4px;
        }
        .prod-item:last-child { border-bottom: none; }
        .prod-name {
            font-weight: 900; font-size: 13px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block;
        }
        .prod-code {
            font-size: 10px; font-weight: 700; color: #444;
            margin-bottom: 1px;
        }
        .prod-barcode-wrap {
            text-align: center; margin: 3px 0 2px; line-height: 0;
            background: #fff;
        }
        .prod-barcode-wrap img {
            max-width: 100%;
            display: inline-block;
            background: #fff;
            padding: 0 12px;
        }
        .prod-detail {
            display: flex; justify-content: space-between;
            font-size: 13px; font-weight: 700; color: #111;
            margin-top: 2px;
        }
        .prod-detail .subt { font-weight: 900; }

        .tk-item-count {
            font-size: 10.5px; font-weight: 700; color: #555;
            text-align: center; margin: 3px 0;
        }

        .totals-box {
            border: 2px solid #111;
            padding: 5px 8px;
            margin: 5px 0;
            border-radius: 2px;
        }
        .total-row {
            display: flex; justify-content: space-between;
            font-size: 13px; font-weight: 700; padding: 1px 0;
        }
        .total-row .lbl { color: #333; }
        .total-row .val { font-weight: 900; }
        .total-grand-row {
            display: flex; justify-content: space-between;
            font-size: 19px; font-weight: 900;
            border-top: 2px solid #111;
            padding-top: 3px; margin-top: 3px;
        }

        .payment-info {
            font-size: 13px; font-weight: 800; color: #222;
            text-align: center; margin: 3px 0;
        }
        .payment-info strong { font-weight: 900; }

        .cambio-row {
            display: flex; justify-content: space-between;
            font-size: 13.5px; font-weight: 800; margin-top: 2px;
        }
        .cambio-row .val { font-weight: 900; }

        .anulada-banner {
            background: #111; color: #fff;
            text-align: center; padding: 3px 0;
            font-weight: 900; font-size: 12px;
            letter-spacing: 4px; margin: 4px 0;
        }
        .motivo-box {
            background: #fef2f2;
            border: 1px dashed #f87171;
            border-radius: 3px;
            padding: 4px 8px;
            font-size: 11px; font-weight: 700;
            margin: 4px 0;
        }
        .motivo-box .mt-lbl { font-weight: 900; display: block; margin-bottom: 2px; font-size: 11px; }

        .barcode-wrap {
            text-align: center;
            margin: 6px 0 3px;
            padding: 0 4px;
        }
        .barcode-wrap svg { display: inline-block; }
        .barcode-text {
            font-size: 12px; font-weight: 900;
            letter-spacing: 1px; margin-top: 2px;
        }

        .tk-footer {
            text-align: center;
            font-size: 9.5px; font-weight: 700;
            color: #555; line-height: 2;
            margin-top: 4px; border-top: 1px dashed #ccc;
            padding-top: 4px;
        }
        .tk-footer .gracias {
            font-size: 14px; font-weight: 900; color: #111;
        }

        @media print {
            @page { margin: 0; }
            html, body {
                background: #fff !important;
                margin: 0 !important; padding: 0 !important;
                display: block !important;
                font-size: 14px !important; color: #000 !important;
            }
            .screen-actions, .screen-warning { display: none !important; }

            .ticket {
                width: 100% !important; max-width: 100% !important;
                box-shadow: none !important; border-radius: 0 !important;
                padding: 3mm 2mm 4mm !important;
                margin: 0 !important; height: auto !important;
            }
            .ticket::before, .ticket::after { display: none !important; }

            .tk-store-name { font-size: 27px !important; }
            .tk-invoice-num { font-size: 20px !important; }
            .total-grand-row { font-size: 21px !important; }
            body { font-size: 14px !important; }
        }
    </style>
</head>
<body>

    <div class="screen-actions">
        <a href="{{ route('facturas.index') }}" class="s-btn s-btn-back">&larr; Volver</a>
        <button onclick="imprimirTicket()" class="s-btn s-btn-print">&#x1F5A8; Imprimir ticket</button>
    </div>
    <div class="screen-warning" style="background:#fef9c3;border:1px solid #facc15;border-radius:8px;padding:6px 12px;margin-bottom:12px;text-align:center;font-size:12px;font-weight:600;color:#92400e;max-width:300px;">
        &#x26A0; Antes de imprimir, desmarca <u>Encabezados y pies de p&aacute;gina</u> en la configuraci&oacute;n de impresi&oacute;n.
    </div>

    <div class="ticket">

        @php
            $company = $factura->company ?? $factura->detalles->first()?->product?->company;
            $totalItems = $factura->detalles->sum('cantidad');
            $metodoPago = $factura->venta?->metodo_pago;
            $showCambio = $metodoPago === 'efectivo';
        @endphp

        {{-- ═══ HEADER ═══ --}}
        <div class="tc">
            @if($company && $company->logo)
                <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" class="tk-logo"><br>
            @endif
            <div class="tk-store-name">{{ $company?->name ?? 'STOREHOUSE' }}</div>
            <div class="tk-tagline">SISTEMA DE GESTI&Oacute;N &bull; POS</div>
            <div class="tk-company-info">
                @if($company)
                    <strong>NIT:</strong> {{ $company->nit }}<br>
                    {{ $company->address }}, {{ $company->city }}
                    @if($company->phone)<br><strong>Tel:</strong> {{ $company->phone }}@endif
                @else
                    <strong>NIT:</strong> 000.000.000-0
                @endif
            </div>
        </div>

        <hr class="sep-dk">

        {{-- ═══ INVOICE INFO ═══ --}}
        <div class="tc">
            <div class="tk-invoice-type">Factura Electr&oacute;nica de Venta</div>
            <div class="tk-invoice-num">{{ $factura->numero_factura }}</div>
            <div class="tk-estado {{ $factura->estado }}">{{ strtoupper($factura->estado) }}</div>
            <div class="tk-resolucion">Res. DIAN 18764000001 &bull; 2024-2026</div>
            <div class="tk-resolucion">CUDE: {{ substr(md5($factura->numero_factura), 0, 20) }}...</div>
        </div>

        @if($factura->estado === 'anulada')
            <div class="anulada-banner">*** A N U L A D A ***</div>
        @endif

        <hr class="sep-db">

        {{-- ═══ TRANSACTION DATA ═══ --}}
        <div class="tk-row">
            <span class="lbl">Fecha de emisi&oacute;n</span>
            <span class="val">{{ $factura->fecha_emision->format('d/m/Y') }}</span>
        </div>
        <div class="tk-row">
            <span class="lbl">Hora</span>
            <span class="val">{{ $factura->created_at->setTimezone('America/Bogota')->format('h:i A') }}</span>
        </div>
        <div class="tk-row">
            <span class="lbl">N&deg; de venta</span>
            <span class="val">{{ $factura->venta?->numero_venta ?? '---' }}</span>
        </div>

        <hr class="sep-dt">

        {{-- ═══ CUSTOMER ═══ --}}
        <div class="tk-row">
            <span class="lbl">Cliente</span>
            <span class="val">{{ $factura->customer?->name ?? 'Consumidor Final' }}</span>
        </div>
        @if($factura->customer?->document)
        <div class="tk-row">
            <span class="lbl">Documento</span>
            <span class="val">{{ $factura->customer->document_type ?? 'CC' }}: {{ $factura->customer->document }}</span>
        </div>
        @endif
        @if($factura->customer?->address)
        <div class="tk-row">
            <span class="lbl">Direcci&oacute;n</span>
            <span class="val" style="font-size:12px;">{{ $factura->customer->address }}</span>
        </div>
        @endif

        <hr class="sep-dt">

        {{-- ═══ PAYMENT METHOD ═══ --}}
        <div class="payment-info">
            M&eacute;todo de pago: <strong>{{ strtoupper($metodoPago ?? '---') }}</strong>
        </div>

        <hr class="sep-db">

        {{-- ═══ PRODUCTS ═══ --}}
        <div class="prod-header">
            <span>Art&iacute;culo</span>
            <span>Subtotal</span>
        </div>

        @foreach($factura->detalles as $detalle)
        @php
            $prodName = $detalle->product?->name ?? 'Producto';
            $cantidad = $detalle->cantidad;
            $precio = $detalle->precio_unitario;
            $subtotal = $detalle->subtotal;
        @endphp
        <div class="prod-item">
            <div class="prod-name">{{ $prodName }}</div>
            <div class="prod-code">ID: {{ str_pad($detalle->product_id ?? 0, 6, '0', STR_PAD_LEFT) }}</div>
            <div class="prod-barcode-wrap">
                @if($detalle->barcode_data)
                    <img src="{{ $detalle->barcode_data }}" style="width:100%;height:auto;background:#fff;" alt="Barcode">
                @endif
            </div>
            <div class="prod-detail">
                <span>{{ $cantidad }} &times; ${{ number_format($precio, 0, ',', '.') }}</span>
                <span class="subt">${{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        <div class="tk-item-count">{{ $totalItems }} art&iacute;culo(s) &mdash; {{ $factura->detalles->count() }} l&iacute;nea(s)</div>

        <hr class="sep-dk">

        {{-- ═══ TOTALS ═══ --}}
        <div class="totals-box">
            <div class="total-row">
                <span class="lbl">Subtotal</span>
                <span class="val">${{ number_format($factura->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($factura->subtotal != $factura->total)
            <div class="total-row">
                <span class="lbl">IVA / Impuestos</span>
                <span class="val">${{ number_format($factura->total - $factura->subtotal, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="total-grand-row">
                <span>TOTAL</span>
                <span>${{ number_format($factura->total, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($showCambio)
        <div class="tk-row" style="margin-top:3px;">
            <span class="lbl">Recibido</span>
            <span class="val">${{ number_format($factura->venta->dinero_recibido, 0, ',', '.') }}</span>
        </div>
        <div class="cambio-row">
            <span>Cambio</span>
            <span class="val">${{ number_format($factura->venta->cambio, 0, ',', '.') }}</span>
        </div>
        @endif

        {{-- ═══ CANCELLATION ═══ --}}
        @if($factura->estado === 'anulada' && $factura->motivo_anulacion)
        <hr class="sep-db">
        <div class="motivo-box">
            <span class="mt-lbl">Motivo de anulación:</span>
            &ldquo;{{ $factura->motivo_anulacion }}&rdquo;
            @if($factura->notasCredito->isNotEmpty())
            <br><strong>N.C.:</strong> {{ $factura->notasCredito->first()->numero_nota_credito }}
            @endif
        </div>
        @endif

        <hr class="sep-db">

        {{-- ═══ QR FACTURA VIRTUAL ═══ --}}
        <div class="barcode-wrap">
            <img src="{{ $factura->qr_data }}" alt="QR factura" style="width:190px;height:190px;background:#fff;padding:6px;border-radius:6px;">
            <div class="barcode-text">ESCANEA PARA VER TU FACTURA</div>
        </div>

        {{-- ═══ FOOTER ═══ --}}
        <div class="tk-footer">
            <div class="gracias">&iexcl;Gracias por su compra!</div>
            <div>{{ now()->setTimezone('America/Bogota')->format('d/m/Y h:i A') }}</div>
            <div style="margin-top:2px;">{{ $company?->name ?? 'Storehouse POS' }} &bull; {{ $company->nit ?? '000.000.000-0' }}</div>
            <div style="font-size:8px;color:#777;margin-top:2px;">Res. DIAN 18764000001 &bull; Del 01/01/2024 al 31/12/2026</div>
        </div>

    </div>

    <script>
        function calcularPageSize() {
            var t = document.querySelector('.ticket');
            var ow = t.style.width, om = t.style.maxWidth, op = t.style.padding;
            t.style.width = '80mm'; t.style.maxWidth = '80mm';
            t.style.padding = '2mm 1.5mm 3mm'; t.style.boxSizing = 'border-box';
            var mm = Math.ceil(t.scrollHeight * 0.264583) + 3;
            t.style.width = ow; t.style.maxWidth = om; t.style.padding = op;
            return mm;
        }

        function inyectarPageSize(mm) {
            var e = document.getElementById('dp-size');
            if (e) e.remove();
            var s = document.createElement('style');
            s.id = 'dp-size';
            s.textContent = '@page { size: 80mm ' + mm + 'mm; margin: 0; }';
            document.head.appendChild(s);
        }

        function imprimirTicket() {
            inyectarPageSize(calcularPageSize());
            setTimeout(function() { window.print(); }, 150);
        }

        var p = new URLSearchParams(window.location.search);
        if (p.get('print') === '1' || p.get('print_direct') === '1') {
            window.addEventListener('load', function() {
                setTimeout(function() {
                    inyectarPageSize(calcularPageSize());
                    setTimeout(function() { window.print(); }, 150);
                }, 600);
            });
        }
    </script>
</body>
</html>