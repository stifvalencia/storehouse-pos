@extends('layout')
@section('title', 'Editar Reporte')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        <h3 class="mb-0">Editar Reporte</h3>
    </div>
    <div class="card-body">

        <form action="{{ route('reports.update', $report) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tipo</label>          
                <select class="form-select" name="type" required>
                    <option value="" disabled>Seleccione un tipo</option>
                    <option value="entrance" {{ old('type', $report->type) == 'entrance' ? 'selected' : '' }}>Entrada (Entrance)</option>
                    <option value="exit" {{ old('type', $report->type) == 'exit' ? 'selected' : '' }}>Salida (Exit)</option>
                    <option value="others" {{ old('type', $report->type) == 'others' ? 'selected' : '' }}>Otros (Others)</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Monto</label>
                <input type="number" step="0.01" class="form-control" name="amount" value="{{ $report->amount }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Total</label>     
                <input type="number" step="0.01" class="form-control" name="total" value="{{ $report->total }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input type="date" class="form-control" name="date" value="{{ $report->date }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="state" required>
                    <option value="active" {{ old('state', $report->state) == 'active' ? 'selected' : '' }}>Activo</option>
                    <option value="inactive" {{ old('state', $report->state) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Factura</label>
                <input type="text" class="form-control" name="invoice" value="{{ $report->invoice }}"required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cajero</label>
                <input type="text" class="form-control" name="cashier" value="{{ $report->cashier }}"required>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Reporte</button>
            <a href="{{ route('reports.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>

    </div>
</div>

@endsection