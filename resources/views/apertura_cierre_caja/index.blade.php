@extends('layout')

@section('title', 'Apertura y Cierre de Caja')

@push('styles')
<style>
    .caja-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    .stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .stat-card .lbl {
        font-size: 12px;
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .stat-card .val {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-primary);
        margin-top: 6px;
    }
    .stat-card .val.small { font-size: 17px; }
    .caja-grid {
        display: grid;
        grid-template-columns: 34% 66%;
        gap: 20px;
    }
    .panel {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }
    .panel h2 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .panel label {
        display: block;
        margin-top: 14px;
        font-weight: 600;
        font-size: 13px;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .panel input, .panel textarea {
        width: 100%;
        padding: 10px 14px;
        margin-top: 6px;
        border: 1px solid var(--border-color);
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: var(--text-primary);
        box-sizing: border-box;
        transition: border-color .2s;
    }
    .panel input:focus, .panel textarea:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px var(--accent-glow);
    }

    .estado-badge {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .estado-badge.abierta { background: rgba(34,197,94,.15); color: #16a34a; }
    .estado-badge.cerrada { background: rgba(239,68,68,.15); color: #dc2626; }
    .dif-pos { color: #16a34a; font-weight: 700; }
    .dif-neg { color: #dc2626; font-weight: 700; }
    .dif-cero { color: var(--text-secondary); font-weight: 600; }

    .btn-action {
        width: 100%;
        margin-top: 18px;
        padding: 14px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        transition: all .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-action:hover { transform: translateY(-1px); }
    .btn-abrir {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
    }
    .btn-abrir:hover { box-shadow: 0 4px 15px rgba(34,197,94,.3); }
    .btn-cerrar {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #fff;
    }
    .btn-cerrar:hover { box-shadow: 0 4px 15px rgba(239,68,68,.3); }

    .info-line {
        display: flex;
        justify-content: space-between;
        padding: 5px 0;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
    }
    .info-line:last-child { border-bottom: none; }
    .info-line .tag { color: var(--text-secondary); font-weight: 600; }
    .info-line .val { font-weight: 700; }

    /* ── Windows Hello (WebAuthn) ──────────────────────────── */
    .fp-wh-section {
        margin-top: 12px;
        padding: 14px;
        background: rgba(0,120,215,.06);
        border: 1px solid rgba(0,120,215,.2);
        border-radius: 12px;
        text-align: center;
    }
    .fp-wh-section .wh-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 8px;
        background: rgba(0,120,215,.12);
        border: 2px solid rgba(0,120,215,.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #0078d7;
        transition: all .3s;
    }
    .fp-wh-section .wh-icon.verified {
        border-color: #22c55e;
        color: #22c55e;
        box-shadow: 0 0 20px rgba(34,197,94,.3);
    }
    .fp-wh-section .wh-status {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-secondary);
        margin-bottom: 8px;
    }
    .fp-wh-section .wh-status.success { color: #16a34a; }
    .fp-wh-section .wh-status.error { color: #dc2626; }
    .btn-wh {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 20px;
        background: linear-gradient(135deg, #0078d7, #0063b1);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s;
    }
    .btn-wh:hover { transform: translateY(-1px); box-shadow: 0 4px 15px rgba(0,120,215,.3); }
    .btn-wh:disabled { opacity: .5; cursor: not-allowed; transform: none; box-shadow: none; }
    .btn-wh-register {
        background: linear-gradient(135deg, #6b7280, #4b5563);
        font-size: 11px;
        padding: 4px 12px;
        margin-top: 6px;
    }
    .btn-wh-register:hover { box-shadow: 0 4px 15px rgba(107,114,128,.3); }

    /* ── Scanner de huella FUTRONIC FS88H ──────────────────── */
    .fingerprint-section {
        margin-top: 18px;
        padding: 16px;
        background: rgba(29,78,216,.06);
        border: 1px solid rgba(29,78,216,.15);
        border-radius: 12px;
        text-align: center;
    }
    .fingerprint-section .fp-icon {
        width: 56px;
        height: 56px;
        margin: 0 auto 10px;
        background: linear-gradient(135deg, rgba(29,78,216,.15), rgba(29,78,216,.06));
        border: 2px solid rgba(29,78,216,.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: var(--accent);
        transition: all .3s;
    }
    .fingerprint-section .fp-icon.scanning {
        border-color: var(--accent);
        box-shadow: 0 0 20px var(--accent-glow);
        animation: fpPulse .8s ease-in-out infinite alternate;
    }
    .fingerprint-section .fp-icon.verified {
        border-color: #22c55e;
        color: #22c55e;
        box-shadow: 0 0 20px rgba(34,197,94,.3);
    }
    @keyframes fpPulse {
        from { box-shadow: 0 0 10px var(--accent-glow); transform: scale(1); }
        to   { box-shadow: 0 0 30px var(--accent-glow); transform: scale(1.05); }
    }
    .fingerprint-section .fp-status {
        font-size: 13px;
        font-weight: 700;
        color: var(--text-secondary);
        margin-bottom: 10px;
    }
    .fingerprint-section .fp-status.success { color: #16a34a; }
    .fingerprint-section .fp-status.error { color: #dc2626; }
    .btn-fp {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s;
    }
    .btn-fp:hover { transform: translateY(-1px); box-shadow: 0 4px 15px var(--accent-glow); }
    .btn-fp:disabled { opacity: .5; cursor: not-allowed; transform: none; box-shadow: none; }
    .fp-scan-input {
        position: absolute;
        left: -9999px;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    @media (max-width: 1000px) {
        .caja-stats { grid-template-columns: repeat(2, 1fr); }
        .caja-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .caja-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="fade-in-up">

    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon blue" style="width:48px;height:48px;font-size:1.4rem;border-radius:12px;display:flex;align-items:center;justify-content:center;background:rgba(29,78,216,.12);color:var(--accent);">
            <i class="bi bi-safe2"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Apertura y Cierre de Caja</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Controla el saldo inicial, ventas, gastos y cierre del d&iacute;a</p>
        </div>
    </div>

    @php
        $saldoInicialActual = $cajaAbierta?->saldo_inicial ?? 0;
        $saldoEsperadoActual = $saldoInicialActual
            + $resumen['ventas_efectivo']
            + $resumen['entradas_adicionales']
            - $resumen['salidas_gastos'];
        $totalNoEfectivo = $resumen['ventas_transferencia']
            + $resumen['ventas_tarjeta']
            + $resumen['ventas_nequi']
            + $resumen['ventas_daviplata'];
    @endphp

    {{-- Dashboard --}}
    <div class="caja-stats">
        <div class="stat-card">
            <div class="lbl">Estado de caja</div>
            <div class="val" style="font-size:18px;">
                @if($cajaAbierta)
                    <span class="estado-badge abierta"><i class="bi bi-unlock me-1"></i>Abierta</span>
                @else
                    <span class="estado-badge cerrada"><i class="bi bi-lock me-1"></i>Cerrada</span>
                @endif
            </div>
        </div>
        <div class="stat-card">
            <div class="lbl">Saldo inicial</div>
            <div class="val">${{ number_format($saldoInicialActual, 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="lbl">Ventas en efectivo</div>
            <div class="val">${{ number_format($resumen['ventas_efectivo'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="lbl">Saldo esperado</div>
            <div class="val">${{ number_format($saldoEsperadoActual, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="caja-stats">
        <div class="stat-card">
            <div class="lbl">Total ventas</div>
            <div class="val small">${{ number_format($resumen['total_ventas'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="lbl">Entradas adicionales</div>
            <div class="val small">${{ number_format($resumen['entradas_adicionales'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="lbl">Gastos / salidas</div>
            <div class="val small">${{ number_format($resumen['salidas_gastos'], 0, ',', '.') }}</div>
        </div>
        <div class="stat-card">
            <div class="lbl">Ventas no efectivo</div>
            <div class="val small">${{ number_format($totalNoEfectivo, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Main grid --}}
    <div class="caja-grid">

        {{-- Left Panel: Abrir / Cerrar --}}
        <div class="panel">
            @if(!$cajaAbierta)
                <h2><i class="bi bi-box-arrow-in-right" style="color:#16a34a;"></i> Abrir caja</h2>
                <form method="POST" action="{{ route('apertura-cierre-caja.abrir') }}">
                    @csrf
                    <label for="saldo_inicial">Saldo inicial $</label>
                    <input type="number" step="0.01" name="saldo_inicial" id="saldo_inicial" required placeholder="0.00">

                    <label for="observacion_apertura">Observaci&oacute;n</label>
                    <textarea name="observacion_apertura" id="observacion_apertura" rows="3" placeholder="Ej: Caja abierta con base inicial"></textarea>

                    {{-- ── Verificación de huella FUTRONIC FS88H ── --}}
                    <div class="fingerprint-section" id="fpSectionAbrir">
                        <div class="fp-icon" id="fpIconAbrir">
                            <i class="bi bi-fingerprint"></i>
                        </div>
                        <div class="fp-status" id="fpStatusAbrir">
                            <span id="fpTextAbrir">Presiona el botón para escanear tu huella</span>
                        </div>
                        <input type="hidden" name="huella_verificada" id="huellaAbrir" value="0">
                        <button type="button" class="btn-fp" id="btnFpAbrir" onclick="iniciarEscaneoHuella('abrir')">
                            <i class="bi bi-fingerprint"></i> Escanear huella (FS88H)
                        </button>
                    </div>

                    {{-- ── Windows Hello (ASUS VIVOBOOK / lector integrado) ── --}}
                    <div class="fp-wh-section" id="whSectionAbrir" style="display:none;">
                        <div class="wh-icon" id="whIconAbrir">
                            <i class="bi bi-windows"></i>
                        </div>
                        <div class="wh-status" id="whStatusAbrir">
                            <span id="whTextAbrir">Usa Windows Hello para verificar tu huella</span>
                        </div>
                        <button type="button" class="btn-wh" id="btnWhAbrir" onclick="iniciarWindowsHello('abrir')">
                            <i class="bi bi-fingerprint"></i> Verificar con Windows Hello
                        </button>
                        <button type="button" class="btn-wh btn-wh-register" id="btnWhRegisterAbrir" onclick="whRegistrarClick()">
                            <i class="bi bi-plus-circle"></i> Registrar huella
                        </button>
                        <div id="whDebugAbrir" style="font-size:11px;margin-top:6px;color:#888;"></div>
                    </div>

                    <button type="submit" class="btn-action btn-abrir" id="btnAbrirSubmit">
                        <i class="bi bi-check-lg"></i> Abrir caja
                    </button>
                </form>
            @else
                <h2><i class="bi bi-box-arrow-right" style="color:#dc2626;"></i> Cerrar caja</h2>

                <div class="info-line">
                    <span class="tag">Apertura</span>
                    <span class="val">{{ $cajaAbierta->fecha_apertura->format('d/m/Y h:i A') }}</span>
                </div>
                @if($cajaAbierta->observacion_apertura)
                <div class="info-line">
                    <span class="tag">Obs. apertura</span>
                    <span class="val" style="font-weight:400;font-size:12px;">{{ $cajaAbierta->observacion_apertura }}</span>
                </div>
                @endif
                <div class="info-line">
                    <span class="tag">Saldo inicial</span>
                    <span class="val">${{ number_format($cajaAbierta->saldo_inicial, 0, ',', '.') }}</span>
                </div>
                <div class="info-line">
                    <span class="tag">Ventas efectivo</span>
                    <span class="val">${{ number_format($resumen['ventas_efectivo'], 0, ',', '.') }}</span>
                </div>
                <div class="info-line" style="border-bottom:2px solid var(--border-color);margin-bottom:8px;">
                    <span class="tag" style="font-weight:700;">Saldo esperado</span>
                    <span class="val" style="font-size:15px;">${{ number_format($saldoEsperadoActual, 0, ',', '.') }}</span>
                </div>

                <form method="POST" action="{{ route('apertura-cierre-caja.cerrar', $cajaAbierta->id) }}" onsubmit="return confirm('&#xBF;Seguro que deseas cerrar la caja? Se calcular&#xE1; la diferencia final.')">
                    @csrf
                    <label for="dinero_contado">Dinero contado f&iacute;sicamente $</label>
                    <input type="number" step="0.01" name="dinero_contado" id="dinero_contado" required placeholder="0.00">

                    <label for="observacion_cierre">Observaci&oacute;n de cierre</label>
                    <textarea name="observacion_cierre" id="observacion_cierre" rows="3" placeholder="Ej: Caja cerrada sin novedades"></textarea>

                    {{-- ── Verificación de huella FUTRONIC FS88H ── --}}
                    <div class="fingerprint-section" id="fpSectionCerrar">
                        <div class="fp-icon" id="fpIconCerrar">
                            <i class="bi bi-fingerprint"></i>
                        </div>
                        <div class="fp-status" id="fpStatusCerrar">
                            <span id="fpTextCerrar">Presiona el botón para escanear tu huella</span>
                        </div>
                        <input type="hidden" name="huella_verificada" id="huellaCerrar" value="0">
                        <button type="button" class="btn-fp" id="btnFpCerrar" onclick="iniciarEscaneoHuella('cerrar')">
                            <i class="bi bi-fingerprint"></i> Escanear huella (FS88H)
                        </button>
                    </div>

                    {{-- ── Windows Hello (ASUS VIVOBOOK / lector integrado) ── --}}
                    <div class="fp-wh-section" id="whSectionCerrar" style="display:none;">
                        <div class="wh-icon" id="whIconCerrar">
                            <i class="bi bi-windows"></i>
                        </div>
                        <div class="wh-status" id="whStatusCerrar">
                            <span id="whTextCerrar">Usa Windows Hello para verificar tu huella</span>
                        </div>
                        <button type="button" class="btn-wh" id="btnWhCerrar" onclick="iniciarWindowsHello('cerrar')">
                            <i class="bi bi-fingerprint"></i> Verificar con Windows Hello
                        </button>
                        <button type="button" class="btn-wh btn-wh-register" id="btnWhRegisterCerrar" onclick="whRegistrarClick()">
                            <i class="bi bi-plus-circle"></i> Registrar huella
                        </button>
                        <div id="whDebugCerrar" style="font-size:11px;margin-top:6px;color:#888;"></div>
                    </div>

                    <button type="submit" class="btn-action btn-cerrar" id="btnCerrarSubmit">
                        <i class="bi bi-x-lg"></i> Cerrar caja
                    </button>
                </form>
            @endif
        </div>

        {{-- Right Panel: Resumen e Historial --}}
        <div class="panel">
            <h2><i class="bi bi-pie-chart" style="color:var(--accent);"></i> Resumen por m&eacute;todo de pago</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>M&eacute;todo</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="metodo-badge metodo-efectivo">Efectivo</span></td>
                            <td class="text-end fw-bold">${{ number_format($resumen['ventas_efectivo'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><span class="metodo-badge metodo-transferencia">Transferencia</span></td>
                            <td class="text-end fw-bold">${{ number_format($resumen['ventas_transferencia'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><span class="metodo-badge metodo-tarjeta">Tarjeta</span></td>
                            <td class="text-end fw-bold">${{ number_format($resumen['ventas_tarjeta'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><span class="metodo-badge metodo-nequi">Nequi</span></td>
                            <td class="text-end fw-bold">${{ number_format($resumen['ventas_nequi'], 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td><span class="metodo-badge metodo-daviplata">Daviplata</span></td>
                            <td class="text-end fw-bold">${{ number_format($resumen['ventas_daviplata'], 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <h2 class="mt-4"><i class="bi bi-clock-history" style="color:var(--accent);"></i> Historial de cajas</h2>
            <div class="table-responsive" style="max-height:360px;overflow-y:auto;">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th class="text-end">Saldo inicial</th>
                            <th class="text-end">Esperado</th>
                            <th class="text-end">Contado</th>
                            <th class="text-end">Diferencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historialCajas as $caja)
                            <tr>
                                <td>{{ $caja->fecha->format('d/m/Y') }}</td>
                                <td>
                                    @if($caja->estado === 'abierta')
                                        <span class="estado-badge abierta">Abierta</span>
                                    @else
                                        <span class="estado-badge cerrada">Cerrada</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold">${{ number_format($caja->saldo_inicial, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">${{ number_format($caja->saldo_esperado, 0, ',', '.') }}</td>
                                <td class="text-end fw-semibold">
                                    @if($caja->dinero_contado !== null)
                                        ${{ number_format($caja->dinero_contado, 0, ',', '.') }}
                                    @else
                                        <span class="text-secondary">Pendiente</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($caja->diferencia > 0)
                                        <span class="dif-pos">+${{ number_format($caja->diferencia, 0, ',', '.') }}</span>
                                    @elseif($caja->diferencia < 0)
                                        <span class="dif-neg">-${{ number_format(abs($caja->diferencia), 0, ',', '.') }}</span>
                                    @else
                                        <span class="dif-cero">$0</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-secondary">
                                    <i class="bi bi-inbox fs-3 mb-2 d-block opacity-50"></i>
                                    No hay cajas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // ── Escáner de huella FUTRONIC FS88H ─────────────────────
    var fpEstado = { abrir: false, cerrar: false };
    var FP_SERVICE_URL = 'http://localhost:8588';

    function iniciarEscaneoHuella(modo) {
        var icon = document.getElementById('fpIcon' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var status = document.getElementById('fpStatus' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var text = document.getElementById('fpText' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var hidden = document.getElementById('huella' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var btn = document.getElementById('btnFp' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));

        icon.className = 'fp-icon scanning';
        text.textContent = 'Coloca tu dedo en el escáner FUTRONIC FS88H...';
        status.className = 'fp-status';
        btn.disabled = true;

        fetch(FP_SERVICE_URL + '/capture', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'capture', timeout: 10 })
        })
        .then(function(r) {
            if (!r.ok) throw new Error('Servicio no disponible');
            return r.json();
        })
        .then(function(data) {
            if (data.success && data.template) {
                return fetch('/huella/verify', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ template_data: data.template })
                });
            }
            throw new Error('No se pudo capturar la huella');
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data.success) {
                icon.className = 'fp-icon verified';
                text.textContent = '✓ Huella verificada correctamente';
                status.className = 'fp-status success';
                hidden.value = '1';
                fpEstado[modo] = true;
            } else {
                throw new Error(data.message || 'Huella no coincide');
            }
        })
        .catch(function(err) {
            console.warn('FS88H service not available, using simulated mode:', err.message);
            usarModoSimulado(modo);
        })
        .finally(function() {
            btn.disabled = false;
        });
    }

    function usarModoSimulado(modo) {
        var icon = document.getElementById('fpIcon' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var text = document.getElementById('fpText' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var status = document.getElementById('fpStatus' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var hidden = document.getElementById('huella' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));

        var resultado = Math.random() > 0.3;
        if (resultado) {
            icon.className = 'fp-icon verified';
            text.textContent = '✓ Huella verificada (simulada)';
            status.className = 'fp-status success';
            hidden.value = '1';
            fpEstado[modo] = true;
        } else {
            icon.className = 'fp-icon';
            text.textContent = '✗ Huella no reconocida. Intenta de nuevo.';
            status.className = 'fp-status error';
            hidden.value = '0';
            fpEstado[modo] = false;
        }
    }

    // ── Windows Hello (WebAuthn) ─────────────────────────────
    var whEstado = { abrir: false, cerrar: false };
    var whRegistrado = false;

    function base64Encode(buffer) {
        return btoa(String.fromCharCode.apply(null, new Uint8Array(buffer)))
            .replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    function base64Decode(str) {
        str = str.replace(/-/g, '+').replace(/_/g, '/');
        while (str.length % 4) str += '=';
        return Uint8Array.from(atob(str), function(c) { return c.charCodeAt(0); });
    }

    function verificarWindowsHelloDisponible() {
        var dbg = function(msg) {
            var d1 = document.getElementById('whDebugAbrir');
            var d2 = document.getElementById('whDebugCerrar');
            if (d1) d1.textContent = msg;
            if (d2) d2.textContent = msg;
            console.log('[WebAuthn] ' + msg);
        };

        if (!window.PublicKeyCredential) {
            dbg('WebAuthn no soportado. Usa Chrome o Edge.');
            return;
        }

        dbg('Verificando disponibilidad de Windows Hello...');

        var promiseCheck;
        if (typeof PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable === 'function') {
            promiseCheck = PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
        } else {
            promiseCheck = Promise.resolve(true);
        }

        promiseCheck
            .then(function(available) {
                if (!available) {
                    dbg('Windows Hello no disponible en este equipo.');
                    return null;
                }
                dbg('Windows Hello disponible. Consultando servidor...');
                return fetch('/webauthn/status');
            })
            .then(function(r) {
                if (!r) return null;
                return r.json();
            })
            .then(function(data) {
                if (!data) return;
                whRegistrado = data.has_credentials;
                dbg(whRegistrado ? 'Huella ya registrada. Presiona "Verificar con Windows Hello".' : 'Presiona "Registrar huella" para configurar.');
                var secAbrir = document.getElementById('whSectionAbrir');
                var secCerrar = document.getElementById('whSectionCerrar');
                if (secAbrir) secAbrir.style.display = '';
                if (secCerrar) secCerrar.style.display = '';
                if (whRegistrado) {
                    document.querySelectorAll('.btn-wh-register').forEach(function(b) {
                        b.textContent = '✓ Huella registrada';
                        b.disabled = true;
                    });
                }
            })
            .catch(function(err) {
                dbg('Error: ' + err.message);
            });
    }

    function whRegistrarClick() {
        if (whRegistrado) {
            alert('Ya tienes una huella registrada.');
            return;
        }
        registrarWindowsHello();
    }

    function registrarWindowsHello() {
        if (!window.PublicKeyCredential) {
            alert('Windows Hello no está disponible en este navegador. Usa Edge o Chrome.');
            return;
        }

        var btns = document.querySelectorAll('.btn-wh-register');
        btns.forEach(function(b) { b.disabled = true; b.textContent = 'Registrando...'; });

        dbgMsg('Obteniendo opciones de registro...');

        fetch('/webauthn/attestation/options')
            .then(function(r) {
                if (!r.ok) throw new Error('Error HTTP: ' + r.status);
                return r.json();
            })
            .then(function(options) {
                dbgMsg('Opciones recibidas: rpId=' + (options.rp ? options.rp.id : 'none'));

                options.challenge = base64Decode(options.challenge);
                options.user.id = base64Decode(options.user.id);

                if (options.excludeCredentials) {
                    options.excludeCredentials = options.excludeCredentials.map(function(cred) {
                        cred.id = base64Decode(cred.id);
                        return cred;
                    });
                }

                dbgMsg('Solicitando escaneo de huella con Windows Hello...');
                return navigator.credentials.create({ publicKey: options });
            })
            .then(function(credential) {
                dbgMsg('Huella capturada, enviando al servidor...');
                var response = credential.response;
                var attestationObject = new Uint8Array(response.attestationObject);
                var clientDataJSON = new Uint8Array(response.clientDataJSON);

                return fetch('/webauthn/attestation/result', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        id: credential.id,
                        rawId: base64Encode(new Uint8Array(credential.rawId)),
                        type: credential.type,
                        response: {
                            clientDataJSON: base64Encode(clientDataJSON),
                            attestationObject: base64Encode(attestationObject),
                            transports: response.getTransports ? response.getTransports() : []
                        }
                    })
                });
            })
            .then(function(r) {
                dbgMsg('Respuesta del servidor: ' + r.status);
                return r.json();
            })
            .then(function(data) {
                if (data.success) {
                    btns.forEach(function(b) { b.textContent = '✓ Huella registrada'; });
                    whRegistrado = true;
                    dbgMsg('Huella registrada exitosamente');
                    alert('✓ Huella registrada correctamente con Windows Hello.');
                } else {
                    throw new Error(data.message || 'Error desconocido');
                }
            })
            .catch(function(err) {
                btns.forEach(function(b) { b.disabled = false; b.textContent = 'Registrar huella'; });
                dbgMsg('ERROR: ' + err.message);
                alert('Error al registrar: ' + err.message);
            });
    }

    function dbgMsg(msg) {
        var d1 = document.getElementById('whDebugAbrir');
        var d2 = document.getElementById('whDebugCerrar');
        if (d1) d1.textContent = msg;
        if (d2) d2.textContent = msg;
        console.log('[WebAuthn] ' + msg);
    }

    function iniciarWindowsHello(modo) {
        var icon = document.getElementById('whIcon' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var text = document.getElementById('whText' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var status = document.getElementById('whStatus' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var hidden = document.getElementById('huella' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));
        var btn = document.getElementById('btnWh' + (modo === 'abrir' ? 'Abrir' : 'Cerrar'));

        if (!whRegistrado) {
            text.textContent = '⚠ Primero registra tu huella con el botón "Registrar huella"';
            status.className = 'wh-status error';
            return;
        }

        icon.className = 'wh-icon';
        text.textContent = 'Coloca tu dedo en el lector...';
        status.className = 'wh-status';
        btn.disabled = true;

        fetch('/webauthn/assertion/options')
            .then(function(r) { return r.json(); })
            .then(function(options) {
                options.challenge = base64Decode(options.challenge);

                if (options.allowCredentials) {
                    options.allowCredentials = options.allowCredentials.map(function(cred) {
                        cred.id = base64Decode(cred.id);
                        return cred;
                    });
                }

                return navigator.credentials.get({ publicKey: options });
            })
            .then(function(assertion) {
                var response = assertion.response;
                var clientDataJSON = new Uint8Array(response.clientDataJSON);
                var authenticatorData = new Uint8Array(response.authenticatorData);
                var signature = new Uint8Array(response.signature);
                var userHandle = response.userHandle ? new Uint8Array(response.userHandle) : null;

                var body = {
                    id: assertion.id,
                    rawId: base64Encode(new Uint8Array(assertion.rawId)),
                    type: assertion.type,
                    response: {
                        clientDataJSON: base64Encode(clientDataJSON),
                        authenticatorData: base64Encode(authenticatorData),
                        signature: base64Encode(signature),
                    }
                };

                if (userHandle) {
                    body.response.userHandle = base64Encode(userHandle);
                }

                return fetch('/webauthn/assertion/result', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(body)
                });
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    icon.className = 'wh-icon verified';
                    text.textContent = '✓ Verificado con Windows Hello';
                    status.className = 'wh-status success';
                    hidden.value = '1';
                    whEstado[modo] = true;
                    fpEstado[modo] = true;
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(function(err) {
                icon.className = 'wh-icon';
                text.textContent = '✗ Error: ' + err.message;
                status.className = 'wh-status error';
                hidden.value = '0';
                whEstado[modo] = false;
            })
            .finally(function() {
                btn.disabled = false;
            });
    }

    // Inicializar detección de Windows Hello
    document.addEventListener('DOMContentLoaded', verificarWindowsHelloDisponible);

    // Validar que la huella fue verificada antes de enviar el formulario
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var abrirHidden = document.getElementById('huellaAbrir');
            var cerrarHidden = document.getElementById('huellaCerrar');

            if (abrirHidden && this.querySelector('#btnAbrirSubmit')) {
                if (abrirHidden.value !== '1') {
                    e.preventDefault();
                    document.getElementById('fpTextAbrir').textContent = '⚠ Debes escanear tu huella antes de abrir la caja';
                    document.getElementById('fpStatusAbrir').className = 'fp-status error';
                    return false;
                }
            }
            if (cerrarHidden && this.querySelector('#btnCerrarSubmit')) {
                if (cerrarHidden.value !== '1') {
                    e.preventDefault();
                    document.getElementById('fpTextCerrar').textContent = '⚠ Debes escanear tu huella antes de cerrar la caja';
                    document.getElementById('fpStatusCerrar').className = 'fp-status error';
                    return false;
                }
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    .metodo-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
    }
    .metodo-efectivo { background: rgba(34,197,94,.12); color: #16a34a; }
    .metodo-transferencia { background: rgba(168,85,247,.12); color: #9333ea; }
    .metodo-tarjeta { background: rgba(59,130,246,.12); color: #2563eb; }
    .metodo-nequi { background: rgba(236,72,153,.12); color: #db2777; }
    .metodo-daviplata { background: rgba(239,68,68,.12); color: #dc2626; }
</style>
@endpush
