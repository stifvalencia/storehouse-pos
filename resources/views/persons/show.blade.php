@extends('layout')

@section('title', 'Ver Persona')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Detalle Persona</h3></div><div class="card-body">

<p class="card-text"><strong>Apellido:</strong> {{ $person->last_name }}</p>
<p class="card-text"><strong>Edad:</strong> {{ $person->age }}</p>
<p class="card-text"><strong>Email:</strong> {{ $person->email }}</p>
<p class="card-text"><strong>Teléfono:</strong> {{ $person->phone }}</p>

<a href="{{ route('persons.index') }}" class="btn btn-secondary mt-3">Volver</a>

</div></div>
@endsection