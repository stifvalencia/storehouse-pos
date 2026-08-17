@extends('layout')

@section('title', 'Lista de facturas')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Lista de facturas</h3>
        </div>
        <div class="card-body">
            @if(Auth::user()->isAdmin())
            <a href="{{ route('invoices.create') }}" class="btn btn-primary mb-3">Crear factura</a>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mt-3">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Descripción</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Cliente</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->description }}</td>
                                <td>{{ $invoice->amount }}</td>
                                <td>{{ $invoice->price }}</td>
                                <td>{{ $invoice->customer }}</td>
                                <td>{{ $invoice->date }}</td>
                                <td>{{ $invoice->state }}</td>
                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-info btn-sm">Ver</a>
                                    @if(Auth::user()->isAdmin())
                                    <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-sm">Editar</a>
                                    <form class="d-inline" action="{{ route('invoices.destroy', $invoice) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection