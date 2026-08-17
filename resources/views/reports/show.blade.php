@extends('layout')

@section('title', 'Mostrar Reporte')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detalles del Reporte</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mt-3">
                    <tr>
                        <th>ID</th>
                        <td>{{ $report->id }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ $report->type }}</td>
                    </tr>
                    <tr>
                        <th>Monto</th>
                        <td>{{ $report->amount }}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td>{{ $report->total }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $report->date }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>{{ $report->state }}</td>
                    </tr>
                    <tr>
                        <th>Factura</th>
                        <td>{{ $report->invoice }}</td>
                    </tr>
                    <tr>
                        <th>Cajero</th>
                        <td>{{ $report->cashier }}</td>
                    </tr>
                </table>
            </div>

            <a href="{{ route('reports.index') }}" class="btn btn-secondary mt-3">Volver</a>

        </div>
    </div>

@endsection