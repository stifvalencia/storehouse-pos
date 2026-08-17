@extends('layout')
@section('title', 'Crear Reporte')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Crear Nuevo Reporte</h3>
        </div>
        <div class="card-body">

            <form action="{{ route('reports.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" name="type" required>
                        <option value="" disabled selected>Seleccione un tipo</option>
                        <option value="entrance">Entrada (Entrance)</option>
                        <option value="exit">Salida (Exit)</option>
                        <option value="others">Otros (Others)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" step="0.01" class="form-control" name="amount" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total</label>
                    <input type="number" step="0.01" class="form-control" name="total" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Fecha</label>
                    <input type="date" class="form-control" name="date" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="state" required>
                        <option value="active">Activo</option>
                        <option value="inactive">Inactivo</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Factura</label>
                    <input type="text" class="form-control" name="invoice" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cajero</label>
                    <input type="text" class="form-control" name="cashier" required>
                </div>

                <button type="submit" class="btn btn-primary">Guardar Reporte</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection