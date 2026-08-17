@extends('layout')

@section('title', 'Ver empresa')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Ver empresa</h1>
            <div class="form-group mb-3">
                <label for="name">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $company->name }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="nit">NIT</label>
                <input type="text" class="form-control" id="nit" name="nit" value="{{ $company->nit }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="address">Dirección</label>
                <input type="text" class="form-control" id="address" name="address" value="{{ $company->address }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="phone">Teléfono</label>
                <input type="text" class="form-control" id="phone" name="phone" value="{{ $company->phone }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="email">Correo electrónico</label>
                <input type="text" class="form-control" id="email" name="email" value="{{ $company->email }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="city">Ciudad</label>
                <input type="text" class="form-control" id="city" name="city" value="{{ $company->city }}" readonly>
            </div>
            <div class="form-group mb-3">
                <label for="logo" class="form-label d-block">Logo</label>
                @if($company->logo)
                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo de {{ $company->name }}" class="img-thumbnail" style="max-width: 200px;">
                @else
                    <span class="text-muted">No tiene logo asignado</span>
                @endif
            </div>
            <a href="{{ route('companies.index') }}" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
@endsection