@extends('layout')

@section('title', 'Lista de Clientes')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Lista de Clientes</h3></div><div class="card-body">

@if(Auth::user()->isAdmin())
<a href="{{ route('customers.create') }}" class="btn btn-primary mb-3">Crear Cliente</a>
@endif

<div class="table-responsive"><table class="table table-bordered table-striped table-hover mt-3">
    <tr>
        <th>ID</th>
        <th>Apellido</th>
        <th>Documento</th>
        <th>Tipo de Documento</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Foto</th>
        <th>Cupo</th>
        <th>Acciones</th>
    </tr>

    @foreach ($customers as $customer)
    <tr>
        <td>{{ $customer->id }}</td>
        <td>{{ $customer->name }}</td>
        <td>{{ $customer->document }}</td>
        <td>{{ $customer->document_type }}</td>
        <td>{{ $customer->phone }}</td>
        <td>{{ $customer->address }}</td>
        <td>{{ $customer->photo }}</td>
        <td>{{ $customer->quota }}</td>
        <td>
            <a href="{{ route('customers.show', $customer) }}" class="btn btn-info btn-sm">Ver</a>
            @if(Auth::user()->isAdmin())
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-warning btn-sm">Editar</a>

            <form class="d-inline" action="{{ route('customers.destroy', $customer) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Eliminar</button>
            </form>
            @endif
        </td>
    </tr>
    @endforeach
</table>
</div>

</div></div>
@endsection