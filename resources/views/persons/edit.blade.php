@extends('layout')

@section('title', 'Editar Persona')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Editar Persona</h3></div><div class="card-body">

<form action="{{ route('persons.update', $person) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3"><input class="form-control" type="text" name="last_name" value="{{ $person->last_name }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="age" value="{{ $person->age }}"></div>
    <div class="mb-3"><input class="form-control" type="email" name="email" value="{{ $person->email }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="phone" value="{{ $person->phone }}"></div>

    <button type="submit" class="btn btn-primary">Actualizar</button> <a href="{{ route('persons.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

</div></div>
@endsection