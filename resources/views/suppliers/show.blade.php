@extends('layout')

@section('title', 'Ver Proveedor')

@section('content')

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detalle Proveedor</h3>
        </div>
        <div class="card-body">

            <p class="card-text"><strong>Nombre:</strong> {{ $supplier->name }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $supplier->email }}</p>
            <p class="card-text"><strong>Correo de empresa:</strong> {{ $supplier->company_email }}</p>
            <p class="card-text"><strong>Teléfono:</strong> {{ $supplier->phone }}</p>
            <p class="card-text"><strong>Teléfono de empresa:</strong> {{ $supplier->company_phone }}</p>
            <p class="card-text"><strong>Producto:</strong> {{ $supplier->product }}</p>
            <p class="card-text"><strong>Foto:</strong> 
                @if($supplier->photo)
                    <img src="{{ asset('storage/' . $supplier->photo) }}" width="100">
                @else
                    No tiene foto
                @endif
            </p>
            <p class="card-text"><strong>Compañía:</strong> {{ $supplier->company }}</p>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary mt-3">Volver</a>

        </div>
    </div>
@endsection