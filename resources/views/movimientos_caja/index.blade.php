@extends('layout')

@section('title', 'Movimientos de Caja - Storehouse')

@section('content')
<div class="fade-in-up">
    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stat-icon bg-warning text-dark" style="width:48px;height:48px;font-size:1.4rem;border-radius:12px;display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-arrow-left-right"></i>
        </div>
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Movimientos de Caja</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Registra ingresos y egresos adicionales de dinero del día</p>
        </div>
    </div>

    <!-- Dashboard de Saldos -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card" style="padding: 1.25rem 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label" style="font-size: .8rem; color: var(--text-secondary); font-weight: 500;">Ventas de hoy</span>
                    <div class="stat-icon bg-primary text-white" style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-cart-check"></i></div>
                </div>
                <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);">${{ number_format($ventasHoy, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card" style="padding: 1.25rem 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label" style="font-size: .8rem; color: var(--text-secondary); font-weight: 500;">Entradas Adicionales</span>
                    <div class="stat-icon bg-success text-white" style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-cash-coin"></i></div>
                </div>
                <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);">${{ number_format($entradasHoy, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card" style="padding: 1.25rem 1.5rem;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label" style="font-size: .8rem; color: var(--text-secondary); font-weight: 500;">Gastos / Salidas</span>
                    <div class="stat-icon bg-danger text-white" style="width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-cash-stack"></i></div>
                </div>
                <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: var(--text-primary);">${{ number_format($salidasHoy, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card" style="padding: 1.25rem 1.5rem; border-left: 4px solid var(--accent);">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="stat-label" style="font-size: .8rem; color: var(--text-secondary); font-weight: 500;">Saldo de Caja</span>
                    <div class="stat-icon text-dark" style="width:36px;height:36px;border-radius:10px;background:rgba(217, 160, 22, 0.2);color:var(--accent);display:flex;align-items:center;justify-content:center;"><i class="bi bi-piggy-bank"></i></div>
                </div>
                <div class="stat-value" style="font-size: 1.75rem; font-weight: 800; color: var(--accent);">${{ number_format($saldoCaja, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Contenedor Principal (Rejilla de 2 Columnas) -->
    <div class="row g-4">
        <!-- Formulario de Registro -->
        <div class="col-lg-4">
            <div class="card p-4">
                <h4 class="fw-bold mb-3" style="font-size:1.1rem;"><i class="bi bi-plus-circle me-2"></i>Registrar Movimiento</h4>
                
                <form method="POST" action="{{ route('movimientos-caja.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de movimiento</label>
                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="entrada">💵 Entrada de dinero</option>
                            <option value="salida">💸 Salida / Gasto</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="concepto" class="form-label">Concepto</label>
                        <input type="text" name="concepto" id="concepto" class="form-control" placeholder="Ej: Pago de arriendo, aporte inicial" required>
                    </div>

                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoría</label>
                        <select name="categoria" id="categoria" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="aporte">Aporte</option>
                            <option value="prestamo">Préstamo</option>
                            <option value="ajuste_caja">Ajuste de caja</option>
                            <option value="arriendo">Arriendo</option>
                            <option value="servicios">Servicios</option>
                            <option value="transporte">Transporte</option>
                            <option value="compra_insumos">Compra de insumos</option>
                            <option value="nomina">Nómina</option>
                            <option value="mantenimiento">Mantenimiento</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="valor" class="form-label">Valor</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="valor" id="valor" class="form-control" placeholder="0" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="metodo_pago" class="form-label">Método de pago</label>
                        <select name="metodo_pago" id="metodo_pago" class="form-select">
                            <option value="">Seleccione</option>
                            <option value="efectivo">Efectivo</option>
                            <option value="transferencia">Transferencia</option>
                            <option value="tarjeta">Tarjeta</option>
                            <option value="nequi">Nequi</option>
                            <option value="daviplata">Daviplata</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control" placeholder="Observación o detalle adicional (opcional)"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-save me-2"></i>Guardar movimiento
                    </button>
                </form>
            </div>
        </div>

        <!-- Listado de Movimientos -->
        <div class="col-lg-8">
            <div class="card p-4">
                <h4 class="fw-bold mb-3" style="font-size:1.1rem;"><i class="bi bi-clock-history me-2"></i>Movimientos de Hoy</h4>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Concepto</th>
                                <th>Categoría</th>
                                <th>Método</th>
                                <th>Valor</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movimientos as $movimiento)
                                <tr style="{{ $movimiento->estado === 'anulado' ? 'opacity: 0.5; text-decoration: line-through;' : '' }}">
                                    <td>
                                        @if($movimiento->tipo === 'entrada')
                                            <span class="badge text-success py-1.5 px-3 rounded-pill" style="background-color: rgba(34, 197, 94, 0.15);"><i class="bi bi-arrow-down-left me-1"></i>Entrada</span>
                                        @else
                                            <span class="badge text-danger py-1.5 px-3 rounded-pill" style="background-color: rgba(239, 68, 68, 0.15);"><i class="bi bi-arrow-up-right me-1"></i>Salida</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $movimiento->concepto }}</div>
                                        @if($movimiento->descripcion)
                                            <small class="text-muted d-block">{{ $movimiento->descripcion }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge text-secondary py-1 px-2.5" style="background-color: rgba(100, 116, 139, 0.15);">{{ ucfirst(str_replace('_', ' ', $movimiento->categoria)) }}</span>
                                    </td>
                                    <td>
                                        <span class="text-secondary">{{ ucfirst($movimiento->metodo_pago ?? 'No aplica') }}</span>
                                    </td>
                                    <td>
                                        <strong class="{{ $movimiento->tipo === 'entrada' ? 'text-success' : 'text-danger' }}">
                                            ${{ number_format($movimiento->valor, 0, ',', '.') }}
                                        </strong>
                                    </td>
                                    <td>
                                        @if($movimiento->estado === 'activo')
                                            <span class="badge text-success" style="background-color: rgba(34, 197, 94, 0.15);">Activo</span>
                                        @else
                                            <span class="badge text-danger" style="background-color: rgba(239, 68, 68, 0.15);">Anulado</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($movimiento->estado === 'activo')
                                            <form method="POST" action="{{ route('movimientos-caja.anular', $movimiento->id) }}" onsubmit="return confirm('¿Seguro que deseas anular este movimiento?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-slash-circle me-1"></i>Anular
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-light" disabled>
                                                <i class="bi bi-x-circle me-1"></i>Anulado
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-secondary">
                                        <i class="bi bi-info-circle fs-3 mb-2 d-block opacity-50"></i>
                                        No hay movimientos registrados hoy.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
