@extends('layout')

@section('title', 'Lista de Personas')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Lista de Personas</h3></div><div class="card-body">

<a href="{{ route('persons.create') }}" class="btn btn-primary mb-3">Crear Persona</a>

<div class="table-responsive"><table class="table table-bordered table-striped table-hover mt-3">
    <tr>
        <th>ID</th>
        <th>Apellido</th>
        <th>Edad</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

    @foreach ($persons as $person)
    <tr>
        <td>{{ $person->id }}</td>
        <td>{{ $person->last_name }}</td>
        <td>{{ $person->age }}</td>
        <td>{{ $person->email }}</td>
        <td>{{ $person->phone }}</td>
        <td>
            <a href="{{ route('persons.show', $person) }}" class="btn btn-info btn-sm">Ver</a>
            <a href="{{ route('persons.edit', $person) }}" class="btn btn-warning btn-sm">Editar</a>

            <form class="d-inline" action="{{ route('persons.destroy', $person) }}" method="POST">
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