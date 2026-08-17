@extends('layout')

@section('title', 'Editar empresa')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Editar empresa</h1>
            <form action="{{ route('companies.update', $company->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="name">Nombre</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $company->name) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="nit">NIT</label>
                    <input type="text" class="form-control" id="nit" name="nit" value="{{ old('nit', $company->nit) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="address">Dirección</label>
                    <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $company->address) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="phone">Teléfono</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $company->phone) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="email">Correo electrónico</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $company->email) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="city">Ciudad</label>
                    <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $company->city) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="logo">Logo</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    @if($company->logo)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo de {{ $company->name }}" width="100">
                            <span class="d-block text-muted style='font-size: 11px;'">Logo actual</span>
                        </div>
                    @endif
                </div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('companies.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endsection