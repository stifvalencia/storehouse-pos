@extends('layout')

@section('title', 'Crear factura')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Crear factura</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('invoices.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="description">Descripción</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="amount">Cantidad</label>
                            <input type="number" class="form-control" id="amount" name="amount" value="{{ old('amount') }}" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="price">Precio</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="customer">Cliente</label>
                            <input type="text" class="form-control" id="customer" name="customer" value="{{ old('customer') }}" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="date">Fecha</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="state">Estado</label>
                            <select class="form-control" id="state" name="state" required>
                                <option value="">Seleccionar...</option>
                                <option value="pendiente" {{ old('state') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="pagada" {{ old('state') == 'pagada' ? 'selected' : '' }}>Pagada</option>
                                <option value="cancelada" {{ old('state') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
@endsection