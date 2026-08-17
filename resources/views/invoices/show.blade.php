@extends('layout')

@section('title', 'Ver factura')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Ver factura</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description">Descripción</label>
                        <input type="text" class="form-control" id="description" name="description"
                            value="{{ $invoice->description }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="amount">Cantidad</label>
                        <input type="number" class="form-control" id="amount" name="amount" value="{{ $invoice->amount }}"
                            readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="price">Precio</label>
                        <input type="number" class="form-control" id="price" name="price" value="{{ $invoice->price }}"
                            readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="customer">Cliente</label>
                        <input type="text" class="form-control" id="customer" name="customer"
                            value="{{ $invoice->customer }}" readonly>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date">Fecha</label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ $invoice->date }}" readonly>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="state">Estado</label>
                        <input type="text" class="form-control" id="state" name="state" value="{{ $invoice->state }}"
                            readonly>
                    </div>
                </div>
            </div>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </div>
@endsection