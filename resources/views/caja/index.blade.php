@extends('layout')

@section('title', 'Caja - Punto de Venta')

@push('styles')
<style>
    /* ── Modal Caja Cerrada (bloqueante) ─────────────────────── */
    .caja-cerrada-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.65);
        backdrop-filter: blur(6px);
        z-index: 99999;
        align-items: center;
        justify-content: center;
    }
    .caja-cerrada-overlay.active { display: flex; }

    .caja-cerrada-modal {
        background: #0f1a2e;
        border: 1px solid rgba(59,130,246,0.3);
        border-radius: 24px;
        padding: 44px 36px 36px;
        width: 100%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 40px rgba(59,130,246,0.08);
        animation: modalCajaIn .4s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes modalCajaIn {
        from { opacity: 0; transform: scale(.8) translateY(30px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .caja-cerrada-modal .icon-wrap {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, rgba(59,130,246,.2), rgba(59,130,246,.08));
        border: 2px solid rgba(59,130,246,.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        color: var(--accent-light);
    }
    .caja-cerrada-modal .modal-title-text {
        font-size: 22px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 8px;
    }
    .caja-cerrada-modal .modal-desc {
        font-size: 14px;
        color: rgba(255,255,255,0.6);
        line-height: 1.6;
        margin-bottom: 28px;
    }
    .caja-cerrada-modal .modal-desc strong {
        color: #60a5fa;
        font-weight: 700;
    }

    .caja-cerrada-modal .btn-caja-abrir {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #ffffff;
        border: none;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
        transition: all .25s;
        box-shadow: 0 4px 20px rgba(29,78,216,0.3);
    }
    .caja-cerrada-modal .btn-caja-abrir:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(29,78,216,0.45);
    }

    .caja-cerrada-modal .btn-cerrar-modal {
        display: inline-block;
        margin-top: 12px;
        background: none;
        border: none;
        color: rgba(255,255,255,0.35);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        padding: 8px 16px;
        transition: color .2s;
    }
    .caja-cerrada-modal .btn-cerrar-modal:hover { color: rgba(255,255,255,0.7); }

    /* ── Dashboard Cards ─────────────────────────────────────── */
    .caja-dashboard {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    .caja-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 20px 24px;
        transition: all .3s ease;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .caja-stat-card:hover {
        border-color: var(--accent);
        box-shadow: 0 0 15px var(--accent-glow);
        transform: translateY(-2px);
    }
    .caja-stat-card .stat-label {
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }
    .caja-stat-card .stat-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-primary);
    }
    .caja-stat-card .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 12px;
    }
    .stat-icon.green  { background: rgba(34,197,94,.12); color: #22c55e; }
    .stat-icon.blue   { background: rgba(59,130,246,.12); color: #3b82f6; }
    .stat-icon.purple  { background: rgba(168,85,247,.12); color: #a855f7; }
    .stat-icon.amber  { background: rgba(29,78,216,.12); color: #1d4ed8; }

    /* ── Layout principal ─────────────────────────────────────── */
    .caja-grid {
        display: grid;
        grid-template-columns: 42% 58%;
        gap: 24px;
    }
    .caja-panel {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .caja-panel h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .caja-panel h2 i {
        color: var(--accent);
        font-size: 1.3rem;
    }

    /* ── Formulario ─────────────────────────────────────── */
    .caja-label {
        display: block;
        margin-top: 14px;
        font-weight: 600;
        font-size: 13px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .caja-input, .caja-select {
        width: 100%;
        padding: 10px 14px;
        margin-top: 6px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        box-sizing: border-box;
        font-size: 14px;
        background: #fff;
        color: var(--text-primary);
        transition: border-color .2s, box-shadow .2s;
    }
    .caja-input:focus, .caja-select:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
    }

    /* ── Buscador de productos ──────────────────────────── */
    .busqueda-contenedor {
        position: relative;
        margin-top: 6px;
    }
    .search-results-list {
        display: none;
        position: absolute;
        width: 100%;
        max-height: 300px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        z-index: 1000;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.15);
        margin-top: 6px;
    }
    .search-results-list::-webkit-scrollbar { width: 6px; }
    .search-results-list::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 6px; }
    .search-item {
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: background 0.15s;
    }
    .search-item:last-child { border-bottom: none; }
    .search-item:hover, .search-item.active { background: rgba(29,78,216,.06); }
    .search-item-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .product-img-thumbnail {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 10px;
        background-color: #f3f4f6;
        border: 1px solid var(--border-color);
    }
    .product-img-placeholder {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: bold;
        text-transform: uppercase;
    }
    .product-info-text {
        display: flex;
        flex-direction: column;
        text-align: left;
    }
    .product-info-text .codigo { font-size: 11px; color: var(--text-secondary); }
    .product-info-text .nombre { font-size: 14px; color: var(--text-primary); font-weight: 600; }
    .product-info-text .stock-label { font-size: 12px; color: #059669; }
    .product-info-text .stock-label.out { color: #dc2626; }
    .product-price-badge {
        font-size: 14px;
        font-weight: 700;
        color: var(--accent);
        background: rgba(29,78,216,.1);
        padding: 4px 12px;
        border-radius: 9999px;
    }

    /* ── Botones ──────────────────────────────────────── */
    .btn-caja-agregar {
        margin-top: 14px;
        padding: 10px 20px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 700;
        font-size: 14px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        transition: all .2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-caja-agregar:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,.3); }

    .btn-caja-principal {
        width: 100%;
        margin-top: 20px;
        padding: 14px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 700;
        font-size: 15px;
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: white;
        transition: all .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-caja-principal:hover { transform: translateY(-1px); box-shadow: 0 4px 15px var(--accent-glow); }

    .btn-caja-cantidad {
        padding: 4px 10px;
        background: var(--bg-card-hover);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        font-size: 14px;
        transition: all .15s;
    }
    .btn-caja-cantidad:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

    .btn-caja-eliminar {
        padding: 4px 10px;
        background: rgba(239,68,68,.1);
        color: #ef4444;
        border: 1px solid rgba(239,68,68,.2);
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        transition: all .15s;
    }
    .btn-caja-eliminar:hover { background: #ef4444; color: #fff; }

    /* ── Tabla de productos en carrito ──────────────── */
    .caja-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }
    .caja-table th {
        padding: 10px;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-secondary);
        font-weight: 600;
    }
    .caja-table td {
        padding: 10px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
        color: var(--text-primary);
        vertical-align: middle;
    }

    /* ── Totales ──────────────────────────────────────── */
    .caja-totales {
        margin-top: 22px;
        padding: 18px;
        background: rgba(29,78,216,.06);
        border: 1px solid rgba(29,78,216,.15);
        border-radius: 12px;
    }
    .caja-totales p {
        margin: 0;
        font-size: 13px;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .total-valor {
        font-size: 28px;
        font-weight: 800;
        color: var(--accent);
        margin-top: 4px;
    }
    .cambio-valor {
        font-size: 22px;
        font-weight: 700;
        color: #22c55e;
        margin-top: 4px;
    }

    /* ── Tabla ventas del día ──────────────────────────── */
    .ventas-hoy-table {
        width: 100%;
        border-collapse: collapse;
    }
    .ventas-hoy-table th {
        padding: 10px 12px;
        border-bottom: 2px solid var(--border-color);
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-secondary);
        font-weight: 600;
    }
    .ventas-hoy-table td {
        padding: 10px 12px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: var(--text-primary);
    }
    .ventas-hoy-table tbody tr:hover {
        background: rgba(29,78,216,.04);
    }
    .metodo-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .metodo-efectivo { background: rgba(34,197,94,.12); color: #16a34a; }
    .metodo-tarjeta { background: rgba(59,130,246,.12); color: #2563eb; }
    .metodo-transferencia { background: rgba(168,85,247,.12); color: #9333ea; }
    .metodo-nequi { background: rgba(236,72,153,.12); color: #db2777; }
    .metodo-daviplata { background: rgba(239,68,68,.12); color: #dc2626; }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-secondary);
    }
    .empty-state i { font-size: 2.5rem; margin-bottom: 10px; display: block; opacity: .3; }

    /* ── Escáner de código de barras ─────────────────── */
    .scanner-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, rgba(29,78,216,.08), rgba(29,78,216,.04));
        border: 2px dashed rgba(29,78,216,.35);
        border-radius: 12px;
        padding: 8px 14px;
        margin-top: 6px;
        transition: all .2s;
    }
    .scanner-box:focus-within {
        border-color: var(--accent);
        background: linear-gradient(135deg, rgba(29,78,216,.12), rgba(29,78,216,.06));
        box-shadow: 0 0 0 3px rgba(29,78,216,.12);
    }
    .scanner-box .sc-icon {
        font-size: 20px;
        color: var(--accent);
        line-height: 1;
    }
    .scanner-box input {
        flex: 1;
        border: none;
        background: transparent;
        font-family: 'Courier New', monospace;
        font-size: 16px;
        font-weight: 700;
        letter-spacing: 1px;
        color: var(--text-primary);
        outline: none;
        padding: 4px 0;
        text-transform: none;
    }
    .scanner-box input::placeholder {
        color: #94a3b8;
        font-weight: 500;
        letter-spacing: 0;
        font-family: inherit;
    }
    .scanner-box.scan-error {
        border-color: #ef4444;
        background: rgba(239,68,68,.08);
        animation: shake .3s ease;
    }
    .scanner-box.scan-ok {
        border-color: #22c55e;
        background: rgba(34,197,94,.1);
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    .scanner-hint {
        font-size: 11px;
        color: var(--text-secondary);
        margin-top: 4px;
        font-weight: 600;
    }
    .scanner-hint code {
        background: rgba(29,78,216,.1);
        color: #1d4ed8;
        padding: 1px 6px;
        border-radius: 5px;
        font-weight: 700;
    }

    /* ── Toast de escaneo ─────────────────────────────── */
    .scan-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 100000;
        min-width: 260px;
        max-width: 340px;
        background: #0f172a;
        color: #fff;
        border-radius: 12px;
        padding: 12px 16px;
        box-shadow: 0 12px 40px rgba(0,0,0,.35);
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateX(120%);
        transition: transform .25s cubic-bezier(.34,1.56,.64,1);
        border-left: 4px solid #22c55e;
    }
    .scan-toast.show { transform: translateX(0); }
    .scan-toast.error { border-left-color: #ef4444; }
    .scan-toast .st-icon { font-size: 20px; line-height: 1; }
    .scan-toast .st-text { font-size: 13px; font-weight: 600; line-height: 1.35; }
    .scan-toast .st-text small { display: block; color: #94a3b8; font-weight: 500; }

    /* ── Flash en fila del carrito ────────────────────── */
    tr.row-flash td { background: rgba(34,197,94,.15) !important; }
    tr.row-flash-error td { background: rgba(239,68,68,.12) !important; }

    /* ── Responsive ──────────────────────────────────── */
    @media (max-width: 1100px) {
        .caja-dashboard { grid-template-columns: repeat(2, 1fr); }
        .caja-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .caja-dashboard { grid-template-columns: 1fr; }
    }

    /* ── Modal de éxito / impresión ──────────────────── */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(4px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }
    .modal-overlay.active { display: flex; }
    .modal-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 36px 32px;
        width: 100%;
        max-width: 420px;
        text-align: center;
        box-shadow: 0 25px 60px rgba(0,0,0,0.35);
        animation: modalIn .3s cubic-bezier(.34,1.56,.64,1);
    }
    @keyframes modalIn {
        from { opacity: 0; transform: scale(.85) translateY(20px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-icon {
        width: 72px;
        height: 72px;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 18px;
        box-shadow: 0 8px 24px rgba(34,197,94,.35);
    }
    .modal-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 6px;
    }
    .modal-subtitle {
        font-size: 14px;
        color: var(--text-secondary);
        margin-bottom: 24px;
        line-height: 1.6;
    }
    .modal-factura-num {
        font-family: 'Courier New', monospace;
        font-size: 1.1rem;
        font-weight: 900;
        color: var(--accent);
        background: rgba(29,78,216,.1);
        border: 1px dashed var(--accent);
        border-radius: 8px;
        padding: 8px 16px;
        display: inline-block;
        margin-bottom: 24px;
        letter-spacing: 1px;
    }
    .modal-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
    }
    .modal-btn {
        padding: 11px 24px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s;
    }
    .modal-btn-print {
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #fff;
    }
    .modal-btn-print:hover { transform: translateY(-1px); box-shadow: 0 4px 15px var(--accent-glow); }
    .modal-btn-close {
        background: var(--bg-card-hover);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
    }
    .modal-btn-close:hover { color: var(--text-primary); }
</style>
@endpush

@section('content')
{{-- ── Modal bloqueante: Caja cerrada ──────────────────── --}}
@if(isset($errorCaja) && $errorCaja)
<div class="caja-cerrada-overlay active" id="modalCajaError">
    <div class="caja-cerrada-modal">
        <div class="icon-wrap"><i class="bi bi-lock-fill"></i></div>
        <div class="modal-title-text">Caja no abierta</div>
        <div class="modal-desc">{{ $errorCaja }}</div>
        <a href="{{ route('apertura-cierre-caja.index') }}" class="btn-caja-abrir">
            <i class="bi bi-safe2-fill"></i> Abrir caja ahora
        </a>
        <button onclick="document.getElementById('modalCajaError').classList.remove('active')" class="btn-cerrar-modal">Cerrar</button>
    </div>
</div>
@elseif(!$cajaAbierta)
<div class="caja-cerrada-overlay active" id="modalCajaBloqueo">
    <div class="caja-cerrada-modal">
        <div class="icon-wrap"><i class="bi bi-lock-fill"></i></div>
        <div class="modal-title-text">Caja cerrada</div>
        <div class="modal-desc">
            La caja del día está <strong>cerrada</strong>. Para registrar ventas y operar en el punto de venta, debes abrir la caja primero.
        </div>
        <a href="{{ route('apertura-cierre-caja.index') }}" class="btn-caja-abrir">
            <i class="bi bi-safe2-fill"></i> Abrir caja ahora
        </a>
    </div>
</div>
@endif

<div class="fade-in-up">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon blue" style="width:48px;height:48px;font-size:1.4rem;">
            <i class="bi bi-cash-stack"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Punto de Venta</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Registra ventas y controla el efectivo del día</p>
        </div>
    </div>

    {{-- Botón de apertura/cierre de caja --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('apertura-cierre-caja.index') }}" class="btn text-white fw-bold d-flex align-items-center gap-2" style="background:linear-gradient(135deg,var(--accent),var(--accent-light));border:none;border-radius:10px;padding:8px 18px;font-size:13px;text-decoration:none;">
            <i class="bi bi-safe2"></i> Apertura / Cierre de Caja
        </a>
    </div>

    {{-- Dashboard Stats --}}
    <div class="caja-dashboard">
        <div class="caja-stat-card fade-in-up delay-1">
            <div class="stat-icon green"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-label">Total ventas de hoy</div>
            <div class="stat-value">${{ number_format($totalVentasHoy, 0, ',', '.') }}</div>
        </div>
        <div class="caja-stat-card fade-in-up delay-2">
            <div class="stat-icon blue"><i class="bi bi-wallet2"></i></div>
            <div class="stat-label">Total efectivo hoy</div>
            <div class="stat-value">${{ number_format($totalEfectivoHoy, 0, ',', '.') }}</div>
        </div>
        <div class="caja-stat-card fade-in-up delay-3">
            <div class="stat-icon purple"><i class="bi bi-credit-card-2-front"></i></div>
            <div class="stat-label">Total tarjeta hoy</div>
            <div class="stat-value">${{ number_format($totalTarjetaHoy, 0, ',', '.') }}</div>
        </div>
        <div class="caja-stat-card fade-in-up delay-4">
            <div class="stat-icon blue"><i class="bi bi-receipt"></i></div>
            <div class="stat-label">Ventas realizadas</div>
            <div class="stat-value">{{ $cantidadVentasHoy }}</div>
        </div>
    </div>

    {{-- Contenido principal --}}
    <div class="caja-grid">
        {{-- Panel izquierdo: Nueva venta --}}
        <div class="caja-panel fade-in-up delay-2">
            <h2><i class="bi bi-cart-plus"></i> Nueva Venta</h2>

            <form method="POST" action="{{ route('caja.store') }}" id="formVenta">
                @csrf

                <label class="caja-label" for="customer_id">Cliente existente</label>
                <select name="customer_id" id="customer_id" class="caja-select">
                    <option value="">Seleccione un cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}">{{ $cliente->name }} - {{ $cliente->document }}</option>
                    @endforeach
                </select>

                <label class="caja-label" for="nombre_cliente">O ingresar nuevo cliente</label>
                <input type="text" name="nombre_cliente" id="nombre_cliente" class="caja-input" placeholder="Nombre del cliente">

                <label class="caja-label" for="documento_cliente">Documento</label>
                <input type="text" name="documento_cliente" id="documento_cliente" class="caja-input" placeholder="Documento del cliente">

                <label class="caja-label" for="searchProducto">Buscar producto</label>
                <div class="busqueda-contenedor">
                    <input type="text" id="searchProducto" class="caja-input" placeholder="🔍 Escribe código o nombre del producto..." autocomplete="off" style="margin-top:0;">
                    <div id="searchResults" class="search-results-list"></div>
                </div>

                <label class="caja-label" for="scanBarcode">📷 Escanear código de barras</label>
                <div class="scanner-box" id="scannerBox">
                    <span class="sc-icon"><i class="bi bi-upc-scan"></i></span>
                    <input type="text" id="scanBarcode" placeholder="Escanea o escribe el código..." autocomplete="off">
                </div>
                <div class="scanner-hint">
                    Escaneo en cadena: el foco vuelve solo al lector. Cantidad: <code>3*7701234567891</code> o <code>2x7701234567891</code>
                </div>

                {{-- Select oculto para compatibilidad --}}
                <select id="productoSelect" style="display: none;">
                    <option value="">Seleccione un producto</option>
                    @foreach($productos as $producto)
                        <option value="{{ $producto->id }}"
                                data-nombre="{{ $producto->name }}"
                                data-precio="{{ $producto->price }}"
                                data-stock="{{ $producto->stock }}"
                                data-barcode="{{ $producto->barcode ?? '' }}"
                                data-imagen="{{ $producto->photo ? asset('storage/' . $producto->photo) : '' }}">
                            {{ $producto->id }} - {{ $producto->name }} - ${{ number_format($producto->price, 0, ',', '.') }} | Stock: {{ $producto->stock }}
                        </option>
                    @endforeach
                </select>

                <div class="d-flex gap-2 mt-3">
                    <button type="button" class="btn-caja-agregar" onclick="agregarProducto()" style="margin-top:0;">
                        <i class="bi bi-plus-circle"></i> Agregar producto
                    </button>
                    <a href="{{ route('products.index') }}" class="btn-caja-agregar" style="margin-top:0;background:linear-gradient(135deg,var(--accent),var(--accent-light));text-decoration:none;">
                        <i class="bi bi-box-seam"></i> Catálogo
                    </a>
                </div>

                <table class="caja-table" id="tablaProductos">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <label class="caja-label" for="metodo_pago">Método de pago</label>
                <select name="metodo_pago" id="metodo_pago" class="caja-select" required>
                    <option value="efectivo">💵 Efectivo</option>
                    <option value="transferencia">🏦 Transferencia</option>
                    <option value="tarjeta">💳 Tarjeta</option>
                    <option value="nequi">📱 Nequi</option>
                    <option value="daviplata">📲 Daviplata</option>
                </select>

                <label class="caja-label" for="dinero_recibido">Dinero recibido</label>
                <input type="number" step="0.01" name="dinero_recibido" id="dinero_recibido" class="caja-input" placeholder="0">

                <div class="caja-totales">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p>Total venta</p>
                            <div class="total-valor">$<span id="totalTexto">0</span></div>
                        </div>
                        <div style="text-align:right;">
                            <p>Cambio</p>
                            <div class="cambio-valor">$<span id="cambioTexto">0</span></div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-caja-principal">
                    <i class="bi bi-check-circle"></i> Guardar Venta
                </button>
            </form>
        </div>

        {{-- Panel derecho: Ventas de hoy --}}
        <div class="caja-panel fade-in-up delay-3">
            <h2><i class="bi bi-clock-history"></i> Ventas de Hoy</h2>

            @if($ventasHoy->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No hay ventas registradas hoy.</p>
                    <small>Las ventas que registres aparecerán aquí.</small>
                </div>
            @else
                <div style="max-height: 600px; overflow-y: auto;">
                    <table class="ventas-hoy-table">
                        <thead>
                            <tr>
                                <th>N° Venta</th>
                                <th>Cliente</th>
                                <th>Método</th>
                                <th>Total</th>
                                <th>Cambio</th>
                                <th>Factura</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventasHoy as $venta)
                                <tr>
                                    <td><strong>{{ $venta->numero_venta }}</strong></td>
                                    <td>{{ $venta->customer?->name ?? 'Sin cliente' }}</td>
                                    <td><span class="metodo-badge metodo-{{ $venta->metodo_pago }}">{{ ucfirst($venta->metodo_pago) }}</span></td>
                                    <td><strong>${{ number_format($venta->total, 0, ',', '.') }}</strong></td>
                                    <td>${{ number_format($venta->cambio, 0, ',', '.') }}</td>
                                    <td>
                                        @if($venta->factura)
                                             <span class="badge text-success py-1 px-2.5 rounded-pill" style="background-color: rgba(34, 197, 94, 0.15); font-weight: bold; font-size: 11px;">
                                                 Facturada
                                             </span>
                                             <div class="mt-1 d-flex align-items-center justify-content-center gap-1.5">
                                                 <small class="text-secondary fw-semibold">{{ $venta->factura->numero_factura }}</small>
                                                 <button type="button" 
                                                         onclick="imprimirFacturaDirecto('{{ route('facturas.show', $venta->factura->id) }}')" 
                                                         class="btn btn-link p-0 text-decoration-none d-inline-flex align-items-center" 
                                                         style="font-size: 13px; color: var(--accent);" 
                                                         title="Imprimir ticket">
                                                     <i class="bi bi-printer"></i>
                                                 </button>
                                             </div>
                                        @elseif($venta->estado === 'pagada')
                                            <form 
                                                method="POST" 
                                                action="{{ route('facturas.generar', $venta->id) }}"
                                                onsubmit="return confirm('¿Deseas generar la factura de esta venta?')"
                                                class="d-inline"
                                            >
                                                @csrf
                                                <button 
                                                    type="submit" 
                                                    class="btn btn-sm text-white py-1 px-2"
                                                    style="background: #16a34a; font-size: 11px; font-weight: 600; border: none; border-radius: 6px;"
                                                >
                                                    <i class="bi bi-file-earmark-plus me-1"></i>Facturar
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge text-danger py-1 px-2.5 rounded-pill" style="background-color: rgba(239, 68, 68, 0.15); font-weight: bold; font-size: 11px;">
                                                Anulada
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ── Modal de confirmación / impresión ─────────────────── --}}
@if(isset($facturaReciente) && $facturaReciente)
<div class="modal-overlay active" id="modalVentaOk">
    <div class="modal-card">
        <div class="modal-icon">✓</div>
        <div class="modal-title">¡Venta registrada!</div>
        <div class="modal-subtitle">La venta y la factura se generaron correctamente. Puedes imprimir el ticket ahora mismo.</div>
        <div class="modal-factura-num">{{ $facturaReciente->numero_factura }}</div>
        <div class="modal-actions">
            <button type="button"
                    onclick="imprimirFacturaDirecto('{{ route('facturas.show', $facturaReciente->id) }}')"
                    class="modal-btn modal-btn-print"
                    id="btnImprimirModal">
                <i class="bi bi-printer-fill"></i> Imprimir ticket
            </button>
            <button onclick="document.getElementById('modalVentaOk').classList.remove('active')" class="modal-btn modal-btn-close">
                Cerrar
            </button>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // ── Toast de escaneo ─────────────────────────────────────────────
    let scanToastTimer = null;
    function mostrarToast(exito, titulo, detalle) {
        let toast = document.getElementById('scanToast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'scanToast';
            toast.className = 'scan-toast';
            document.body.appendChild(toast);
        }
        toast.classList.remove('error');
        toast.classList.toggle('error', !exito);
        toast.innerHTML = '<span class="st-icon"><i class="bi ' + (exito ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger') + '"></i></span>' +
            '<span class="st-text">' + titulo + '<small>' + (detalle || '') + '</small></span>';
        toast.classList.add('show');
        clearTimeout(scanToastTimer);
        scanToastTimer = setTimeout(() => toast.classList.remove('show'), 2500);
    }

    // ── Sonidos (Web Audio API) ──────────────────────────────────────
    let audioCtx = null;
    function beepOk() {
        try {
            audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            const o = audioCtx.createOscillator();
            const g = audioCtx.createGain();
            o.connect(g); g.connect(audioCtx.destination);
            o.frequency.value = 880; o.type = 'sine';
            g.gain.setValueAtTime(0.2, audioCtx.currentTime);
            g.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.15);
            o.start(); o.stop(audioCtx.currentTime + 0.15);
        } catch (e) {}
    }
    function beepError() {
        try {
            audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            const o = audioCtx.createOscillator();
            const g = audioCtx.createGain();
            o.connect(g); g.connect(audioCtx.destination);
            o.frequency.value = 180; o.type = 'square';
            g.gain.setValueAtTime(0.15, audioCtx.currentTime);
            g.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.25);
            o.start(); o.stop(audioCtx.currentTime + 0.25);
        } catch (e) {}
    }

    let productosVenta = [];
    const productoSelect = document.getElementById('productoSelect');
    const searchProducto = document.getElementById('searchProducto');
    const searchResults = document.getElementById('searchResults');
    const tablaProductosBody = document.querySelector('#tablaProductos tbody');
    const totalTexto = document.getElementById('totalTexto');
    const cambioTexto = document.getElementById('cambioTexto');
    const dineroRecibido = document.getElementById('dinero_recibido');
    const metodoPago = document.getElementById('metodo_pago');

    // Cargar productos en memoria para búsqueda local
    const productosDB = Array.from(productoSelect.options)
        .filter(option => option.value !== '')
        .map(option => {
            const id = option.value;
            return {
                id: id,
                nombre: option.dataset.nombre || '',
                precio: parseFloat(option.dataset.precio) || 0,
                stock: parseInt(option.dataset.stock) || 0,
                imagen: option.dataset.imagen || '',
                codigo: id,
                codigoBarra: 'SH-' + String(id).padStart(6, '0'),
                barcode: (option.dataset.barcode || '').toLowerCase()
            };
        });

    // Buscador + escáner de código de barras
    var scanTimeout = null;
    var ultimoQuery = '';

    function autoAgregarPorCodigo(query) {
        if (!query) return false;
        const exacto = productosDB.find(p =>
            p.codigoBarra.toLowerCase() === query ||
            p.codigo === query ||
            (p.barcode !== '' && p.barcode === query)
        );
        if (exacto) {
            productoSelect.value = exacto.id;
            agregarProducto();
            searchProducto.value = '';
            searchResults.style.display = 'none';
            searchProducto.focus();
            return true;
        }
        return false;
    }

    // ── Escáner dedicado de código de barras ─────────────────────────
    const scanBarcode = document.getElementById('scanBarcode');
    const scannerBox = document.getElementById('scannerBox');
    let scanTimer = null;

    function procesarEscaner(valor) {
        const raw = valor.trim();
        if (!raw) { return; }

        // Soporte de cantidad: "3*7701234567891" o "2x7701234567891"
        let cantidad = 1;
        let codigo = raw.toLowerCase();
        const match = raw.match(/^(\d+)[*xX](.+)$/);
        if (match) {
            cantidad = parseInt(match[1], 10);
            codigo = match[2].trim().toLowerCase();
        }

        const producto = productosDB.find(p =>
            (p.barcode !== '' && p.barcode === codigo) ||
            p.codigoBarra.toLowerCase() === codigo ||
            p.codigo === codigo
        );

        if (!producto) {
            scannerBox.classList.add('scan-error');
            beepError();
            mostrarToast(false, 'Código no encontrado', 'El código "' + raw.toUpperCase() + '" no corresponde a ningún producto.');
            setTimeout(() => scannerBox.classList.remove('scan-error'), 600);
            scanBarcode.value = '';
            scanBarcode.focus();
            return;
        }

        // Agregar con la cantidad escaneada
        productoSelect.value = producto.id;
        agregarProducto();

        if (cantidad > 1) {
            let item = productosVenta.find(i => i.product_id === producto.id);
            const extra = Math.min(cantidad - 1, item.stock - item.cantidad);
            if (extra > 0) {
                item.cantidad += extra;
                renderizarTabla();
            }
        }

        // Feedback visual
        scannerBox.classList.add('scan-ok');
        setTimeout(() => scannerBox.classList.remove('scan-ok'), 400);
        beepOk();
        mostrarToast(true, producto.nombre, '$' + formatoMoneda(producto.precio) + ' × ' + cantidad + ' · ' + (producto.barcode || producto.codigoBarra).toUpperCase());

        // Flash en la fila del carrito
        const fila = Array.from(tablaProductosBody.querySelectorAll('tr')).find(tr =>
            tr.querySelector('input[name*="product_id"]')?.value === producto.id
        );
        if (fila) {
            fila.classList.add('row-flash');
            setTimeout(() => fila.classList.remove('row-flash'), 900);
        }

        // Limpiar y devolver foco (escaneo en cadena)
        scanBarcode.value = '';
        scanBarcode.focus();
    }

    scanBarcode.addEventListener('input', function() {
        clearTimeout(scanTimer);
        scanTimer = setTimeout(() => procesarEscaner(this.value), 300);
    });

    scanBarcode.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(scanTimer);
            procesarEscaner(this.value);
        }
    });

    // Enfocar el escáner al entrar a la página de caja
    window.addEventListener('load', () => scanBarcode.focus());

    searchProducto.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        ultimoQuery = query;

        if (query.length === 0) {
            searchResults.style.display = 'none';
            return;
        }

        const filtrados = productosDB.filter(p =>
            p.nombre.toLowerCase().includes(query) ||
            p.codigo.toLowerCase().includes(query) ||
            p.codigoBarra.toLowerCase().includes(query)
        );

        renderizarResultados(filtrados);

        clearTimeout(scanTimeout);
        scanTimeout = setTimeout(function() {
            autoAgregarPorCodigo(query);
        }, 200);
    });

    function renderizarResultados(lista) {
        searchResults.innerHTML = '';
        if (lista.length === 0) {
            searchResults.innerHTML = '<div style="padding: 14px; color: var(--text-secondary); font-size: 14px; text-align: center;"><i class="bi bi-search"></i> No se encontraron productos</div>';
            searchResults.style.display = 'block';
            return;
        }

        lista.forEach(item => {
            const row = document.createElement('div');
            row.className = 'search-item';

            let imgHTML = '';
            if (item.imagen) {
                imgHTML = `<img src="${item.imagen}" class="product-img-thumbnail" alt="${item.nombre}">`;
            } else {
                const inicial = item.nombre.charAt(0).toUpperCase();
                imgHTML = `<div class="product-img-placeholder">${inicial}</div>`;
            }

            row.innerHTML = `
                <div class="search-item-left">
                    ${imgHTML}
                    <div class="product-info-text">
                        <span class="codigo">${item.codigoBarra}</span>
                        <span class="nombre">${item.nombre}</span>
                        <span class="stock-label ${item.stock <= 0 ? 'out' : ''}">Stock: ${item.stock}</span>
                    </div>
                </div>
                <div class="product-price-badge">$${formatoMoneda(item.precio)}</div>
            `;

            row.addEventListener('click', function() {
                seleccionarYAgregar(item.id);
            });

            searchResults.appendChild(row);
        });

        searchResults.style.display = 'block';
    }

    function seleccionarYAgregar(id) {
        productoSelect.value = id;
        agregarProducto();
        searchProducto.value = '';
        searchResults.style.display = 'none';
        searchProducto.focus();
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.busqueda-contenedor')) {
            searchResults.style.display = 'none';
        }
    });

    searchProducto.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(scanTimeout);
            if (!autoAgregarPorCodigo(ultimoQuery)) {
                const primerElemento = searchResults.querySelector('.search-item');
                if (primerElemento) primerElemento.click();
            }
        }
    });

    function agregarProducto() {
        const option = productoSelect.options[productoSelect.selectedIndex];
        if (!option.value) { alert('Seleccione un producto.'); return; }

        const productoId = option.value;
        const existente = productosVenta.find(item => item.product_id === productoId);

        if (existente) {
            if (existente.cantidad < existente.stock) existente.cantidad++;
            else alert('No hay más stock disponible para este producto.');
        } else {
            productosVenta.push({
                product_id: productoId,
                nombre: option.dataset.nombre,
                precio: parseFloat(option.dataset.precio),
                stock: parseInt(option.dataset.stock),
                cantidad: 1
            });
        }
        renderizarTabla();
    }

    function aumentarCantidad(productId) {
        const item = productosVenta.find(item => item.product_id === productId);
        if (item.cantidad < item.stock) item.cantidad++;
        else alert('No hay más stock disponible.');
        renderizarTabla();
    }

    function disminuirCantidad(productId) {
        const item = productosVenta.find(item => item.product_id === productId);
        if (item.cantidad > 1) item.cantidad--;
        renderizarTabla();
    }

    function eliminarProducto(productId) {
        productosVenta = productosVenta.filter(item => item.product_id !== productId);
        renderizarTabla();
    }

    function renderizarTabla() {
        tablaProductosBody.innerHTML = '';
        productosVenta.forEach((item, index) => {
            const subtotal = item.precio * item.cantidad;
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.nombre}<input type="hidden" name="productos[${index}][product_id]" value="${item.product_id}"></td>
                <td>$${formatoMoneda(item.precio)}</td>
                <td>
                    <button type="button" class="btn-caja-cantidad" onclick="disminuirCantidad('${item.product_id}')">−</button>
                    <strong style="margin: 0 8px;">${item.cantidad}</strong>
                    <button type="button" class="btn-caja-cantidad" onclick="aumentarCantidad('${item.product_id}')">+</button>
                    <input type="hidden" name="productos[${index}][cantidad]" value="${item.cantidad}">
                </td>
                <td><strong>$${formatoMoneda(subtotal)}</strong></td>
                <td><button type="button" class="btn-caja-eliminar" onclick="eliminarProducto('${item.product_id}')"><i class="bi bi-trash3"></i></button></td>
            `;
            tablaProductosBody.appendChild(row);
        });
        calcularTotal();
    }

    function calcularTotal() {
        let total = productosVenta.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
        totalTexto.textContent = formatoMoneda(total);
        calcularCambio(total);
    }

    function calcularCambio(total = null) {
        if (total === null) total = productosVenta.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
        const esEfectivo = metodoPago.value === 'efectivo';
        dineroRecibido.disabled = !esEfectivo;
        dineroRecibido.placeholder = esEfectivo ? '0' : 'Solo para efectivo';
        if (!esEfectivo) dineroRecibido.value = '';
        const recibido = parseFloat(dineroRecibido.value) || 0;
        let cambio = esEfectivo ? recibido - total : 0;
        if (cambio < 0) cambio = 0;
        cambioTexto.textContent = formatoMoneda(cambio);
    }

    function formatoMoneda(valor) {
        return new Intl.NumberFormat('es-CO').format(valor);
    }

    dineroRecibido.addEventListener('input', () => calcularCambio());
    metodoPago.addEventListener('change', () => calcularCambio());
    calcularCambio();

    document.getElementById('formVenta').addEventListener('submit', function(e) {
        if (productosVenta.length === 0) {
            e.preventDefault();
            alert('Debe agregar al menos un producto.');
        }
    });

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
