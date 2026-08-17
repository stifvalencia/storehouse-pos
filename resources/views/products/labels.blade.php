@extends('layout')

@section('title', 'Etiquetas de Productos — Storehouse')

@push('styles')
<style>
    .labels-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .label-select-all {
        font-size: 13px;
        font-weight: 600;
    }
    .labels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
    }
    .label-card {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 14px;
        cursor: pointer;
        transition: all .18s ease;
        position: relative;
        user-select: none;
    }
    .label-card:hover { border-color: var(--accent); box-shadow: 0 4px 14px rgba(0,0,0,.08); }
    .label-card.selected { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(29,78,216,.15); }
    .label-card .lc-check {
        position: absolute; top: 10px; right: 10px;
        width: 20px; height: 20px;
        border-radius: 50%;
        background: var(--accent);
        color: #fff; font-size: 12px;
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transform: scale(.5);
        transition: all .15s ease;
    }
    .label-card.selected .lc-check { opacity: 1; transform: scale(1); }
    .label-card input { display: none; }

    .label-preview {
        border: 1.5px dashed #cbd5e1;
        border-radius: 8px;
        padding: 12px 8px;
        text-align: center;
        font-family: 'Courier New', monospace;
    }
    .label-preview .lp-store { font-size: 14px; font-weight: 900; letter-spacing: 2px; }
    .label-preview .lp-name { font-size: 12px; font-weight: 700; margin: 4px 0 2px; }
    .label-preview .lp-price { font-size: 14px; font-weight: 900; margin-bottom: 4px; }
    .label-preview .lp-barcode { background: #fff; }
    .label-preview .lp-barcode img { max-width: 100%; height: auto; }
    .label-preview .lp-code { font-size: 10px; color: #444; margin-top: 3px; letter-spacing: 1px; font-weight: 700; }

    .label-paper {
        width: 58mm;
        margin: 0 auto;
        background: #fff;
        border: 1px dashed #94a3b8;
        padding: 4mm 3mm;
        text-align: center;
        font-family: 'Courier New', monospace;
        page-break-after: always;
    }
    .label-paper .p-store { font-size: 13px; font-weight: 900; letter-spacing: 2px; }
    .label-paper .p-name { font-size: 11px; font-weight: 700; margin: 3px 0 2px; }
    .label-paper .p-price { font-size: 13px; font-weight: 900; margin-bottom: 3px; }
    .label-paper .p-barcode {
        background: #fff;
        padding: 0 4mm;
    }
    .label-paper .p-barcode img { width: 100%; height: auto; }
    .label-paper .p-code { font-size: 9.5px; color: #111; margin-top: 3px; letter-spacing: 1px; font-weight: 700; }

    @media print {
        body { background: #fff; }
        .no-print { display: none !important; }
        .labels-grid { display: none; }
        .print-area { display: block !important; }
        @page { margin: 5mm; }
    }
    .print-area { display: none; }
</style>
@endpush

@section('content')
<div class="fade-in-up">

    <div class="labels-toolbar no-print">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Etiquetas de Productos</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Selecciona los productos y escanea el código de barras de sus etiquetas</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <label class="label-select-all">
                <input type="checkbox" id="selectAll" class="form-check-input me-1">
                Seleccionar todos
            </label>
            <button type="button" class="btn text-white fw-bold" id="btnImprimir" style="background:linear-gradient(135deg,#16a34a,#15803d);border:none;border-radius:10px;padding:10px 22px;">
                <i class="bi bi-printer-fill me-1"></i> Imprimir etiquetas (<span id="countSel">0</span>)
            </button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="labels-grid no-print" id="labelsGrid">
        @forelse($products as $product)
        <div class="label-card {{ request('ids') && in_array($product->id, explode(',', request('ids'))) ? 'selected' : '' }}" data-id="{{ $product->id }}">
            <span class="lc-check"><i class="bi bi-check-lg"></i></span>
            <input type="checkbox" class="label-chk" value="{{ $product->id }}"
                   {{ request('ids') && in_array($product->id, explode(',', request('ids'))) ? 'checked' : '' }}>
            <div class="label-preview">
                <div class="lp-store">STOREHOUSE</div>
                <div class="lp-name">{{ $product->name }}</div>
                <div class="lp-price">${{ number_format($product->price, 0, ',', '.') }}</div>
                <div class="lp-barcode"><img src="{{ $product->label_barcode }}" alt="barcode"></div>
                <div class="lp-code">{{ $product->label_code }}</div>
            </div>
        </div>
        @empty
        <div class="text-center py-5 text-secondary" style="grid-column:1/-1;">
            <i class="bi bi-box-seam fs-1 opacity-25 d-block mb-2"></i>
            No hay productos para etiquetar.
        </div>
        @endforelse
    </div>

    {{-- Área imprimible --}}
    <div class="print-area" id="printArea"></div>

</div>
@endsection

@push('scripts')
<script>
    const cards = Array.from(document.querySelectorAll('.label-card'));
    const chks = Array.from(document.querySelectorAll('.label-chk'));
    const btnImprimir = document.getElementById('btnImprimir');
    const countSel = document.getElementById('countSel');
    const selectAll = document.getElementById('selectAll');

    function actualizarConteo() {
        const n = chks.filter(c => c.checked).length;
        countSel.textContent = n;
        btnImprimir.disabled = n === 0;
        btnImprimir.style.opacity = n === 0 ? '.5' : '1';
        selectAll.checked = n === chks.length && n > 0;
    }

    cards.forEach(card => {
        card.addEventListener('click', () => {
            const chk = card.querySelector('.label-chk');
            chk.checked = !chk.checked;
            card.classList.toggle('selected', chk.checked);
            actualizarConteo();
        });
        const chk = card.querySelector('.label-chk');
        chk.addEventListener('change', () => {
            card.classList.toggle('selected', chk.checked);
            actualizarConteo();
        });
    });

    selectAll.addEventListener('change', () => {
        chks.forEach(c => c.checked = selectAll.checked);
        cards.forEach(c => c.classList.toggle('selected', selectAll.checked));
        actualizarConteo();
    });

    function escaparHtml(str) {
        return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    btnImprimir.addEventListener('click', () => {
        const seleccionados = cards.filter(c => c.querySelector('.label-chk').checked);
        if (seleccionados.length === 0) return;

        let html = '';
        seleccionados.forEach(card => {
            const nombre = card.querySelector('.lp-name').textContent.trim();
            const precio = card.querySelector('.lp-price').textContent.trim();
            const imgSrc = card.querySelector('.lp-barcode img').src;
            const codigo = card.querySelector('.lp-code').textContent.trim();
            html += `
                <div class="label-paper">
                    <div class="p-store">STOREHOUSE</div>
                    <div class="p-name">${escaparHtml(nombre)}</div>
                    <div class="p-price">${escaparHtml(precio)}</div>
                    <div class="p-barcode"><img src="${imgSrc}" alt="barcode"></div>
                    <div class="p-code">${escaparHtml(codigo)}</div>
                </div>`;
        });

        document.getElementById('printArea').innerHTML = html;

        setTimeout(() => { window.print(); }, 200);
    });
</script>
@endpush
