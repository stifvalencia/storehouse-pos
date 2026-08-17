@extends('layout')

@section('title', 'Crear Proveedor')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Crear Proveedor</h3></div><div class="card-body">

<form action="{{ route('suppliers.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3"><input class="form-control" type="text" name="name" placeholder="Nombre" value="{{ old('name') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="email" placeholder="Email" value="{{ old('email') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="company_email" placeholder="Correo de empresa" value="{{ old('company_email') }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="phone" placeholder="Teléfono" value="{{ old('phone') }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="company_phone" placeholder="Teléfono de empresa" value="{{ old('company_phone') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="product" placeholder="Producto" value="{{ old('product') }}"></div>
    <div class="mb-3"><input class="form-control" type="file" name="photo" placeholder="Foto" value="{{ old('photo') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="company" placeholder="Compañía" value="{{ old('company') }}"></div>

    <button type="submit" class="btn btn-primary">Guardar</button> <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

</div></div>
@endsection