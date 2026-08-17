@extends('layout')

@section('title', 'Crear Persona')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Crear Persona</h3></div><div class="card-body">

<form action="{{ route('persons.store') }}" method="POST">
    @csrf

    <div class="mb-3"><input class="form-control" type="text" name="last_name" placeholder="Apellido" value="{{ old('last_name') }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="age" placeholder="Edad" value="{{ old('age') }}"></div>
    <div class="mb-3"><input class="form-control" type="email" name="email" placeholder="Email" value="{{ old('email') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="phone" placeholder="Teléfono" value="{{ old('phone') }}"></div>

    <button type="submit" class="btn btn-primary">Guardar</button> <a href="{{ route('persons.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

</div></div>
@endsection