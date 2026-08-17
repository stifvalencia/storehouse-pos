@extends('layout')

@section('title', 'Producto — ' . $product->name)

@push('styles')
<style>
    .product-detail-grid {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Tarjeta de imagen */
    .product-image-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0,0,0,.06);
    }
    .product-image-wrap {
        aspect-ratio: 1;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .product-image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-image-placeholder {
        font-size: 5rem;
        color: #cbd5e1;
        text-align: center;
    }
    .product-image-placeholder span {
        display: block;
        font-size: 80px;
        font-weight: 900;
        color: #e2e8f0;
        text-transform: uppercase;
        letter-spacing: -3px;
    }

    /* Barcode card */
    .barcode-card {
        padding: 16px;
        background: var(--bg-card);
        border-top: 1px solid var(--border-color);
        text-align: center;
    }
    .barcode-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }
    #product-barcode {
        max-width: 100%;
    }
    .barcode-actions {
        display: flex;
        gap: 8px;
        margin-top: 10px;
    }
    .barcode-btn {
        flex: 1;
        padding: 8px 0;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
    }
    .barcode-btn-copy {
        background: var(--bg-card-hover, #f1f5f9);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .barcode-btn-print {
        background: linear-gradient(135deg, #1d4ed8, #3b82f6);
        color: #fff;
    }
    .barcode-btn-print:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(29,78,216,.3); }

    /* Info card */
    .product-info-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 28px;
        box-shadow: 0 4px 14px rgba(0,0,0,.06);
    }
    .product-name-heading {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 4px;
    }
    .product-category-badge {
        display: inline-block;
        background: rgba(29,78,216,.12);
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        margin-bottom: 20px;
    }

    /* Stats row */
    .product-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    .product-stat {
        background: var(--bg-card-hover, #f8fafc);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .product-stat .stat-val {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--text-primary);
    }
    .product-stat .stat-val.price { color: #16a34a; }
    .product-stat .stat-val.cost  { color: #dc2626; }
    .product-stat .stat-val.stock { color: #2563eb; }
    .product-stat .stat-lbl {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 2px;
    }

    /* Detail rows */
    .detail-section-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-secondary);
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px solid var(--border-color);
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 0;
        border-bottom: 1px solid var(--border-color, #f1f5f9);
        font-size: 13px;
    }
    .detail-row:last-child { border-bottom: none; }
    .detail-row .dl { color: var(--text-secondary); font-weight: 500; }
    .detail-row .dv { color: var(--text-primary); font-weight: 600; text-align: right; }

    /* Company badge */
    .company-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(59,130,246,.08);
        border: 1px solid rgba(59,130,246,.2);
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 13px;
        font-weight: 600;
        color: #1d4ed8;
    }
    .company-badge img {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        object-fit: contain;
    }

    /* Botones acción */
    .product-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }
    .btn-action {
        padding: 10px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s;
    }
    .btn-back { background: var(--bg-card-hover,#f1f5f9); color: var(--text-secondary); border: 1px solid var(--border-color); }
    .btn-edit { background: linear-gradient(135deg, var(--accent), var(--accent-light)); color: #fff; }
    .btn-edit:hover { transform: translateY(-1px); box-shadow: 0 4px 12px var(--accent-glow); }

    @media (max-width: 900px) {
        .product-detail-grid { grid-template-columns: 1fr; }
        .product-stats { grid-template-columns: repeat(2, 1fr); }
    }

    /* Print etiqueta barcode */
    @media print {
        .screen-no-print { display: none !important; }
        .product-detail-grid { display: block; }
        .barcode-card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; margin: 0 auto; max-width: 300px; }
    }
</style>
@endpush

@section('content')
<div class="fade-in-up">

    {{-- Encabezado de página --}}
    <div class="d-flex align-items-center gap-3 mb-4 screen-no-print">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Detalle del Producto</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Información completa y código de barras</p>
        </div>
    </div>

    <div class="product-detail-grid">

        {{-- ── Columna izquierda: imagen + barcode ── --}}
        <div>
            <div class="product-image-card">
                <div class="product-image-wrap">
                    @if($product->photo)
                        <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}">
                    @else
                        <div class="product-image-placeholder">
                            <span>{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
                <div class="barcode-card">
                    <div class="barcode-label">Código de barras del producto</div>
                    <svg id="product-barcode"></svg>
                    <div style="font-family: 'Courier New', monospace; font-size: 11px; color: var(--text-secondary); margin-top: 4px;">
                        {{ $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT) }}
                    </div>
                    <div class="barcode-actions">
                        <button class="barcode-btn barcode-btn-copy" onclick="copiarCodigo()">📋 Copiar</button>
                        <button class="barcode-btn barcode-btn-print" onclick="imprimirEtiqueta()">🖨 Etiqueta</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Columna derecha: info ── --}}
        <div class="product-info-card screen-no-print">
            <h2 class="product-name-heading">{{ $product->name }}</h2>
            @if($product->category)
                <span class="product-category-badge">{{ $product->category }}</span>
            @endif

            {{-- Stats rápidas --}}
            <div class="product-stats">
                <div class="product-stat">
                    <div class="stat-val price">${{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="stat-lbl">Precio venta</div>
                </div>
                <div class="product-stat">
                    <div class="stat-val cost">${{ number_format($product->cost, 0, ',', '.') }}</div>
                    <div class="stat-lbl">Costo</div>
                </div>
                <div class="product-stat">
                    <div class="stat-val stock">{{ $product->stock }}</div>
                    <div class="stat-lbl">Stock</div>
                </div>
            </div>

            {{-- Detalles --}}
            <div class="detail-section-title">Información del producto</div>
            <div class="detail-row">
                <span class="dl">Código de barras</span>
                <span class="dv" style="font-family: 'Courier New', monospace; color: #1d4ed8;">
                    {{ $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT) }}
                </span>
            </div>
            @if($product->supplier)
            <div class="detail-row">
                <span class="dl">Proveedor</span>
                <span class="dv">{{ $product->supplier }}</span>
            </div>
            @endif
            @if($product->unit_of_measurement)
            <div class="detail-row">
                <span class="dl">Unidad de medida</span>
                <span class="dv">{{ $product->unit_of_measurement }}</span>
            </div>
            @endif
            <div class="detail-row">
                <span class="dl">Compañía asociada</span>
                <span class="dv">
                    @if($product->company)
                        <span class="company-badge">
                            @if($product->company->logo)
                                <img src="{{ asset('storage/' . $product->company->logo) }}" alt="">
                            @endif
                            {{ $product->company->name }}
                        </span>
                    @else
                        <span style="color: var(--text-secondary);">Sin compañía</span>
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="dl">Margen de ganancia</span>
                <span class="dv" style="color: {{ ($product->price - $product->cost) > 0 ? '#16a34a' : '#dc2626' }};">
                    @php $margin = $product->price - $product->cost; @endphp
                    ${{ number_format(abs($margin), 0, ',', '.') }}
                    ({{ $product->cost > 0 ? round(($margin / $product->cost) * 100) : 0 }}%)
                </span>
            </div>

            {{-- Acciones --}}
            <div class="product-actions">
                <a href="{{ route('products.index') }}" class="btn-action btn-back">← Volver</a>
                <a href="{{ route('products.edit', $product) }}" class="btn-action btn-edit">✏️ Editar producto</a>
            </div>
        </div>

    </div>

</div>

{{-- Template de etiqueta para impresión --}}
<div id="label-print-template" style="display:none;">
    <div style="font-family:'Courier New',monospace; text-align:center; padding:16px; border:2px solid #000; max-width:300px; margin:auto; border-radius:8px;">
        <div style="font-size:18px; font-weight:900; letter-spacing:3px; margin-bottom:4px;">STOREHOUSE</div>
        <div style="font-size:13px; font-weight:700; margin-bottom:6px;">{{ $product->name }}</div>
        <div style="font-size:12px; margin-bottom:6px;">Precio: <strong>${{ number_format($product->price, 0, ',', '.') }}</strong></div>
        <div id="label-barcode-wrap"></div>
        <div style="font-size:10px; margin-top:4px; color:#555;">{{ $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    const productCode = '{{ $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT) }}';

    // Generar barcode del producto
    JsBarcode("#product-barcode", productCode, {
        format: "CODE128",
        width: 2,
        height: 55,
        displayValue: false,
        margin: 6,
        lineColor: "#000",
        background: "#fff"
    });

    // Copiar código
    function copiarCodigo() {
        navigator.clipboard.writeText(productCode).then(() => {
            const btn = document.querySelector('.barcode-btn-copy');
            btn.textContent = '✅ Copiado';
            setTimeout(() => { btn.textContent = '📋 Copiar'; }, 1800);
        });
    }

    // Imprimir etiqueta
    function imprimirEtiqueta() {
        const win = window.open('', '_blank', 'width=420,height=520');
        win.document.write(`
        <!DOCTYPE html><html><head>
        <meta charset="UTF-8">
        <title>Etiqueta — {{ $product->name }}</title>
        <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>
        <style>
            * { margin:0; padding:0; box-sizing:border-box; }
            body { font-family:'Courier New',monospace; display:flex; align-items:center; justify-content:center; min-height:100vh; background:#f0f4f8; }
            .label { background:#fff; border:2px solid #1e293b; border-radius:10px; padding:20px 24px; text-align:center; min-width:280px; }
            .store-name { font-size:20px; font-weight:900; letter-spacing:4px; margin-bottom:6px; }
            .prod-name { font-size:14px; font-weight:700; margin-bottom:8px; border-bottom:1px dashed #ccc; padding-bottom:8px; }
            .prod-price { font-size:22px; font-weight:900; color:#1d4ed8; margin-bottom:10px; }
            .prod-code { font-size:10px; color:#777; margin-top:6px; }
        </style>
        </head><body>
        <div class="label">
            <div class="store-name">STOREHOUSE</div>
            <div class="prod-name">{{ addslashes($product->name) }}</div>
            <div class="prod-price">${{ number_format($product->price, 0, ',', '.') }}</div>
            <svg id="lbl-bc"></svg>
            <div class="prod-code">{{ $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
        <script>
            JsBarcode("#lbl-bc", "${productCode}", {
                format:"CODE128", width:2, height:50,
                displayValue:false, margin:6,
                lineColor:"#000", background:"#fff"
            });
            window.addEventListener("load", function() {
                setTimeout(function() { window.print(); window.close(); }, 500);
            });
        <\/script>
        </body></html>`);
        win.document.close();
    }
</script>
@endpush