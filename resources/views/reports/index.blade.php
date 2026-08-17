@extends('layout')

@section('title', 'Lista de Reportes')

@section('content')

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Lista de Reportes</h3>
        </div>
        <div class="card-body">

            <a href="{{ route('reports.create') }}" class="btn btn-primary mb-3">Crear Reporte</a>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mt-3">
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Total</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Factura</th>
                        <th>Cajero</th>
                        <th>Acciones</th>
                    </tr>

                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $report->id }}</td>
                            <td>{{ $report->type }}</td>
                            <td>{{ $report->amount }}</td>
                            <td>{{ $report->total }}</td>
                            <td>{{ $report->date }}</td>
                            <td>{{ $report->state }}</td>
                            <td>{{ $report->invoice }}</td>
                            <td>{{ $report->cashier }}</td>
                            <td>
                                <a href="{{ route('reports.show', $report) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-warning btn-sm">Editar</a>

                                <form class="d-inline" action="{{ route('reports.destroy', $report) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                </table>
            </div>

        </div>
    </div>
@endsection