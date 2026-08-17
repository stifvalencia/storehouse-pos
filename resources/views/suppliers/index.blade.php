@extends('layout')

@section('title', 'Lista de Proveedores')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Lista de Proveedores</h3></div><div class="card-body">

<a href="{{ route('suppliers.create') }}" class="btn btn-primary mb-3">Crear Proveedor</a>

<div class="table-responsive"><table class="table table-bordered table-striped table-hover mt-3">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Correo de empresa</th>
        <th>Teléfono</th>
        <th>Teléfono de empresa</th>
        <th>Producto</th>
        <th>Foto</th>
        <th>Compañía</th>
        <th>Acciones</th>
    </tr>

    @foreach ($suppliers as $supplier)
    <tr>
        <td>{{ $supplier->id }}</td>
        <td>{{ $supplier->name }}</td>
        <td>{{ $supplier->email }}</td>
        <td>{{ $supplier->company_email }}</td>
        <td>{{ $supplier->phone }}</td>
        <td>{{ $supplier->company_phone }}</td>
        <td>{{ $supplier->product }}</td>
        <td>{{ $supplier->photo }}</td>
        <td>{{ $supplier->company }}</td>
        <td>
            <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-info btn-sm">Ver</a>
            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-warning btn-sm">Editar</a>

            <form class="d-inline" action="{{ route('suppliers.destroy', $supplier) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-primary mb-3">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach

</table></div>

</div></div>
@endsection