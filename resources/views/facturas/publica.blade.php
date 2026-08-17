<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura {{ $factura->numero_factura }} — Storehouse</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(160deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 12px 40px;
            color: #0f172a;
        }

        .badge-ok { background: #22c55e; color: #fff; }
        .badge-danger { background: #ef4444; color: #fff; }

        .invoice {
            background: #fff;
            width: 100%;
            max-width: 600px;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .18);
            overflow: hidden;
        }

        .inv-head {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #fff;
            padding: 26px 26px 20px;
            position: relative;
        }
        .inv-head::after {
            content: '';
            position: absolute;
            inset: auto -10% -22px 40%;
            width: 90px; height: 90px;
            background: radial-gradient(circle, rgba(255,255,255,.14), transparent 70%);
            border-radius: 50%;
        }
        .inv-head .store { font-size: 25px; font-weight: 900; letter-spacing: 5px; }
        .inv-head .type {
            font-size: 12px; font-weight: 700; letter-spacing: 2px;
            color: #cbd5e1; text-transform: uppercase; margin-top: 2px;
        }
        .inv-head .num {
            font-size: 20px; font-weight: 800; letter-spacing: 1px;
            margin-top: 10px; color: #fbbf24;
        }
        .inv-head .estado {
            display: inline-block;
            font-size: 12px; font-weight: 800;
            padding: 4px 14px; border-radius: 999px;
            margin-top: 8px; letter-spacing: 1px;
        }
        .inv-head .company {
            font-size: 12px; color: #e2e8f0; margin-top: 8px; line-height: 1.6;
        }

        .inv-body { padding: 22px 26px 10px; }

        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }
        .meta .m-item { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 12px; }
        .meta .m-item .k { font-size: 11px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: .5px; }
        .meta .m-item .v { font-size: 14px; font-weight: 800; margin-top: 2px; }

        .section-title {
            font-size: 12px; font-weight: 800; color: #475569;
            text-transform: uppercase; letter-spacing: 1.5px;
            margin: 16px 0 8px;
            padding-bottom: 6px;
            border-bottom: 2px solid #1e293b;
        }

        table.items { width: 100%; border-collapse: collapse; font-size: 14px; }
        table.items th {
            text-align: left; font-size: 11px; text-transform: uppercase;
            color: #475569; letter-spacing: 1px;
            padding: 6px 4px; border-bottom: 1px solid #e2e8f0;
        }
        table.items th.r, table.items td.r { text-align: right; }
        table.items td {
            padding: 8px 4px;
            border-bottom: 1px dashed #e2e8f0;
            font-weight: 600;
        }
        table.items .p-name { font-weight: 800; }
        table.items .p-sub { font-size: 11px; color: #64748b; font-weight: 500; }

        .totals { margin-top: 14px; margin-left: auto; width: 100%; }
        .totals .t-row {
            display: flex; justify-content: space-between;
            font-size: 14px; font-weight: 600; color: #334155;
            padding: 4px 0;
        }
        .totals .t-row.grand {
            font-size: 20px; font-weight: 900; color: #0f172a;
            border-top: 2px solid #0f172a; margin-top: 6px; padding-top: 8px;
        }
        .totals .t-row.grand .val { color: #16a34a; }

        .anulado-box {
            background: #fef2f2; border: 1.5px dashed #f87171; border-radius: 10px;
            padding: 10px 14px; margin-top: 14px; font-size: 13px; font-weight: 700; color: #b91c1c;
        }

        .inv-foot {
            padding: 16px 26px 22px;
            text-align: center;
        }
        .inv-foot .gracias { font-size: 16px; font-weight: 900; }
        .inv-foot .powered {
            font-size: 11px; color: #64748b; margin-top: 8px; font-weight: 600;
        }
        .verificado {
            display: inline-flex; align-items: center; gap: 6px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            color: #15803d; font-size: 12px; font-weight: 800;
            padding: 6px 12px; border-radius: 999px; margin-top: 10px;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .invoice { box-shadow: none; border-radius: 0; }
        }
    </style>
</head>
<body>

    @php
        $company = $factura->company ?? $factura->detalles->first()?->product?->company;
        $metodoPago = $factura->venta?->metodo_pago;
    @endphp

    <div class="invoice">

        {{-- ═══ HEADER ═══ --}}
        <div class="inv-head">
            <div class="store">{{ $company?->name ?? 'STOREHOUSE' }}</div>
            <div class="type">Factura Electrónica de Venta</div>
            <div class="num">{{ $factura->numero_factura }}</div>
            <span class="estado {{ $factura->estado === 'anulada' ? 'badge-danger' : 'badge-ok' }}">{{ strtoupper($factura->estado) }}</span>
            <div class="company">
                @if($company)
                    <strong>{{ $company->name }}</strong> &bull; NIT {{ $company->nit }}<br>
                    {{ $company->address }}, {{ $company->city }}
                    @if($company->phone) &bull; Tel: {{ $company->phone }} @endif
                @else
                    <strong>Storehouse</strong> &bull; NIT 000.000.000-0
                @endif
            </div>
        </div>

        <div class="inv-body">

            {{-- ═══ META ═══ --}}
            <div class="meta">
                <div class="m-item">
                    <div class="k">Fecha de emisión</div>
                    <div class="v">{{ $factura->fecha_emision->format('d/m/Y') }} &middot; {{ $factura->created_at->setTimezone('America/Bogota')->format('h:i A') }}</div>
                </div>
                <div class="m-item">
                    <div class="k">Método de pago</div>
                    <div class="v">{{ strtoupper($metodoPago ?? '---') }}</div>
                </div>
                <div class="m-item">
                    <div class="k">Cliente</div>
                    <div class="v">{{ $factura->customer?->name ?? 'Consumidor Final' }}</div>
                </div>
                <div class="m-item">
                    <div class="k">Documento</div>
                    <div class="v">{{ $factura->customer?->document ? ($factura->customer->document_type ?? 'CC') . ': ' . $factura->customer->document : '---' }}</div>
                </div>
            </div>

            {{-- ═══ ITEMS ═══ --}}
            <div class="section-title">Detalle de la venta</div>
            <table class="items">
                <thead>
                    <tr>
                        <th>Artículo</th>
                        <th class="r">Cant.</th>
                        <th class="r">Precio</th>
                        <th class="r">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($factura->detalles as $detalle)
                    <tr>
                        <td>
                            <div class="p-name">{{ $detalle->product?->name ?? 'Producto' }}</div>
                            <div class="p-sub">{{ $detalle->product?->barcode ?? 'ID: ' . str_pad($detalle->product_id ?? 0, 6, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td class="r">{{ $detalle->cantidad }}</td>
                        <td class="r">${{ number_format($detalle->precio_unitario, 0, ',', '.') }}</td>
                        <td class="r">${{ number_format($detalle->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- ═══ TOTALS ═══ --}}
            <div class="totals">
                <div class="t-row"><span>Subtotal</span><span>${{ number_format($factura->subtotal, 0, ',', '.') }}</span></div>
                @if($factura->subtotal != $factura->total)
                <div class="t-row"><span>IVA / Impuestos</span><span>${{ number_format($factura->total - $factura->subtotal, 0, ',', '.') }}</span></div>
                @endif
                @if($metodoPago === 'efectivo' && $factura->venta)
                <div class="t-row"><span>Recibido</span><span>${{ number_format($factura->venta->dinero_recibido, 0, ',', '.') }}</span></div>
                <div class="t-row"><span>Cambio</span><span>${{ number_format($factura->venta->cambio, 0, ',', '.') }}</span></div>
                @endif
                <div class="t-row grand"><span>TOTAL</span><span class="val">${{ number_format($factura->total, 0, ',', '.') }}</span></div>
            </div>

            @if($factura->estado === 'anulada' && $factura->motivo_anulacion)
            <div class="anulado-box">
                <strong>Motivo de anulación:</strong> &ldquo;{{ $factura->motivo_anulacion }}&rdquo;
                @if($factura->notasCredito->isNotEmpty())
                    <br>Nota de crédito asociada: <strong>{{ $factura->notasCredito->first()->numero_nota_credito }}</strong>
                @endif
            </div>
            @endif
        </div>

        <div class="inv-foot">
            <div class="verificado">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M20 6L9 17l-5-5"/></svg>
                Documento emitido electrónicamente y verificado
            </div>
            <div class="gracias" style="margin-top:10px;">&iexcl;Gracias por su compra!</div>
            <div class="powered">Generado por Storehouse POS &bull; Res. DIAN 18764000001 &bull; 2024-2026</div>
        </div>

    </div>

</body>
</html>
