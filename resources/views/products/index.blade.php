@extends('layout')

@section('title', 'Productos — STOREHOUSE')

@push('styles')
<style>
    .products-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 20px;
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all .2s;
    }
    .btn-create:hover { transform: translateY(-1px); box-shadow: 0 4px 15px var(--accent-glow); color: #fff; }

    /* Grid de productos */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 18px;
    }
    .product-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        transition: all .3s ease;
    }
    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(0,0,0,.1);
        border-color: var(--accent);
    }

    /* Imagen del producto */
    .product-card-img {
        aspect-ratio: 1;
        overflow: hidden;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    .product-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-card-img-placeholder {
        font-size: 60px;
        font-weight: 900;
        color: #e2e8f0;
        letter-spacing: -2px;
    }
    .stock-badge-overlay {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0,0,0,.55);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 20px;
        backdrop-filter: blur(4px);
    }
    .stock-badge-overlay.out { background: rgba(220,38,38,.8); }
    .stock-badge-overlay.low { background: rgba(217,119,6,.8); }

    /* Mini barcode en el card */
    .product-card-barcode {
        padding: 8px 12px;
        border-bottom: 1px solid var(--border-color);
        background: var(--bg-card-hover, #f8fafc);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .barcode-mini-code {
        font-family: 'Courier New', monospace;
        font-size: 11px;
        color: var(--text-secondary);
        font-weight: 600;
    }
    .barcode-mini-svg svg { height: 28px; }

    /* Cuerpo del card */
    .product-card-body { padding: 14px; }
    .product-card-name {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .product-card-cat {
        font-size: 11px;
        color: var(--text-secondary);
        margin-bottom: 10px;
    }
    .product-card-price {
        font-size: 18px;
        font-weight: 900;
        color: var(--accent);
        margin-bottom: 12px;
    }

    /* Acciones */
    .product-card-actions {
        display: flex;
        gap: 6px;
    }
    .pca-btn {
        flex: 1;
        padding: 7px 0;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all .15s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }
    .pca-view  { background: rgba(59,130,246,.12); color: #2563eb; }
    .pca-edit  { background: rgba(29,78,216,.12); color: #1d4ed8; }
    .pca-del   { background: rgba(239,68,68,.12); color: #dc2626; }
    .pca-view:hover { background: #2563eb; color: #fff; }
    .pca-edit:hover { background: var(--accent); color: #fff; }
    .pca-del:hover  { background: #dc2626; color: #fff; }

    /* Vacío */
    .empty-products {
        grid-column: 1/-1;
        text-align: center;
        padding: 60px 20px;
        color: var(--text-secondary);
    }
    .empty-products i { font-size: 3rem; opacity: .25; display: block; margin-bottom: 12px; }
</style>
@endpush

@section('content')
<div class="fade-in-up">

    <div class="products-header">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Productos</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Catálogo de productos con códigos de barras</p>
        </div>
        @if(Auth::user()->isAdmin())
        <div class="d-flex gap-2">
            <a href="{{ route('products.labels') }}" class="btn-create" style="background:linear-gradient(135deg,#16a34a,#15803d);">
                <i class="bi bi-tags-fill"></i> Etiquetas
            </a>
            <a href="{{ route('products.create') }}" class="btn-create">
                <i class="bi bi-plus-circle-fill"></i> Nuevo producto
            </a>
        </div>
        @endif
    </div>

    {{-- Buscador con escáner de código de barras --}}
    <div class="card p-3 mb-4" style="background:rgba(29,78,216,.06);border:1px solid rgba(29,78,216,.15);border-radius:12px;">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:24px;line-height:1;color:var(--accent);"><i class="bi bi-upc-scan"></i></div>
            <div style="flex:1;">
                <label for="searchProducto" class="form-label fw-bold mb-1" style="font-size:13px;">
                    Buscar producto por c&oacute;digo de barras o nombre
                </label>
                <input type="text" id="searchProducto" class="form-control form-control-lg"
                       placeholder="Escanea o escribe el c&oacute;digo de barras, nombre o referencia..."
                       autofocus
                       style="font-family:'Courier New',monospace;font-weight:700;letter-spacing:1px;font-size:16px;">
            </div>
        </div>
        <div id="searchResults" class="mt-2" style="display:none;"></div>
    </div>

    <div class="products-grid" id="productsGrid">
        @forelse($products as $product)
        @php
            $code = $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT);
            $stockClass = $product->stock <= 0 ? 'out' : ($product->stock <= 5 ? 'low' : '');
        @endphp

        <div class="product-card fade-in-up">

            {{-- Imagen --}}
            <div class="product-card-img">
                @if($product->photo)
                    <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-card-img-placeholder">
                        {{ strtoupper(substr($product->name, 0, 1)) }}
                    </div>
                @endif
                <span class="stock-badge-overlay {{ $stockClass }}">
                    Stock: {{ $product->stock }}
                </span>
            </div>

            {{-- Mini barcode --}}
            <div class="product-card-barcode">
                <span class="barcode-mini-code">{{ $code }}</span>
                <div class="barcode-mini-svg">
                    <svg class="product-barcode-mini" data-code="{{ $code }}"></svg>
                </div>
            </div>

            {{-- Info --}}
            <div class="product-card-body">
                <div class="product-card-name" title="{{ $product->name }}">{{ $product->name }}</div>
                <div class="product-card-cat">{{ $product->category ?? 'Sin categoría' }}</div>
                <div class="product-card-price">${{ number_format($product->price, 0, ',', '.') }}</div>

                <div class="product-card-actions">
                    <a href="{{ route('products.show', $product) }}" class="pca-btn pca-view">
                        <i class="bi bi-eye"></i> Ver
                    </a>
                    <a href="{{ route('products.labels', ['ids' => $product->id]) }}" class="pca-btn" style="background:rgba(22,163,74,.12);color:#15803d;">
                        <i class="bi bi-tag"></i> Etiqueta
                    </a>
                    @if(Auth::user()->isAdmin())
                    <a href="{{ route('products.edit', $product) }}" class="pca-btn pca-edit">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form class="d-inline flex-fill" action="{{ route('products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar {{ addslashes($product->name) }}?')">
                        @csrf @method('DELETE')
                        <button class="pca-btn pca-del w-100">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="empty-products">
            <i class="bi bi-box-seam"></i>
            <p class="fw-semibold">No hay productos registrados.</p>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('products.create') }}" class="btn-create mt-2" style="display:inline-flex;">
                    <i class="bi bi-plus-circle-fill"></i> Crear primer producto
                </a>
            @endif
        </div>
        @endforelse
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    // Generar mini-barcodes en la lista
    document.querySelectorAll('.product-barcode-mini').forEach(function(el) {
        const code = el.getAttribute('data-code');
        JsBarcode(el, code, {
            format: "CODE128",
            width: 1.5,
            height: 28,
            displayValue: false,
            margin: 4,
            lineColor: "#000",
            background: "#fff"
        });
    });

    // ── Buscador con escáner de código de barras ─────────
    const searchInput = document.getElementById('searchProducto');
    const resultsDiv = document.getElementById('searchResults');
    const productsGrid = document.getElementById('productsGrid');
    const productCards = Array.from(document.querySelectorAll('.product-card'));

    // Construir base de datos local de productos
    const productData = productCards.map(function(card) {
        const barcodeEl = card.querySelector('.product-barcode-mini');
        const nameEl = card.querySelector('.product-card-name');
        const code = barcodeEl ? barcodeEl.getAttribute('data-code') : '';
        const name = nameEl ? nameEl.textContent.trim() : '';
        return { card: card, code: code, name: name };
    });

    var scanTimer = null;

    function buscarProductos(query) {
        if (!query) {
            productCards.forEach(function(c) { c.style.display = ''; });
            resultsDiv.style.display = 'none';
            return;
        }
        var q = query.toLowerCase().trim();
        var encontrados = productData.filter(function(p) {
            return p.code.toLowerCase().includes(q) || p.name.toLowerCase().includes(q);
        });
        var ocultos = productData.filter(function(p) {
            return !p.code.toLowerCase().includes(q) && !p.name.toLowerCase().includes(q);
        });
        encontrados.forEach(function(p) { p.card.style.display = ''; });
        ocultos.forEach(function(p) { p.card.style.display = 'none'; });

        if (encontrados.length === 1 && encontrados[0].code.toLowerCase() === q) {
            encontrados[0].card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            encontrados[0].card.style.borderColor = 'var(--accent)';
            encontrados[0].card.style.boxShadow = '0 0 20px var(--accent-glow)';
            setTimeout(function() {
                encontrados[0].card.style.borderColor = '';
                encontrados[0].card.style.boxShadow = '';
            }, 2000);
        }

        resultsDiv.innerHTML = '<div class="text-secondary" style="font-size:13px;font-weight:600;">' +
            encontrados.length + ' producto(s) encontrado(s)' +
            (q.match(/^SH-/i) ? ' &mdash; C&oacute;digo de barras: <strong>' + q.toUpperCase() + '</strong>' : '') +
            '</div>';
        resultsDiv.style.display = 'block';
    }

    searchInput.addEventListener('input', function() {
        clearTimeout(scanTimer);
        var val = this.value;
        scanTimer = setTimeout(function() { buscarProductos(val); }, 150);
    });

    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(scanTimer);
            buscarProductos(this.value);
        }
    });

    // Si hay un parámetro ?codigo=SH-XXXXXX en la URL, auto-buscar
    var urlParams = new URLSearchParams(window.location.search);
    var codigoParam = urlParams.get('codigo');
    if (codigoParam) {
        searchInput.value = codigoParam;
        buscarProductos(codigoParam);
    }
</script>
@endpush