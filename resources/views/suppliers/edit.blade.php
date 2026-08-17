@extends('layout')

@section('title', 'Editar Proveedor')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Editar Proveedor</h3></div><div class="card-body">

<form action="{{ route('suppliers.update', $supplier) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3"><input class="form-control" type="text" name="name" value="{{ $supplier->name }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="email" value="{{ $supplier->email }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="company_email" value="{{ $supplier->company_email }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="phone" value="{{ $supplier->phone }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="company_phone" value="{{ $supplier->company_phone }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="product" value="{{ $supplier->product }}"></div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input class="form-control" type="file" accept="image/*" name="photo">
        @if($supplier->photo)
            <img src="{{ asset('storage/' . $supplier->photo) }}" width="100" class="mt-2">
        @endif
    </div>
    <div class="mb-3"><input class="form-control" type="text" name="company" value="{{ $supplier->company }}"></div>

    <button type="submit" class="btn btn-primary">Actualizar</button> <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

</div></div>
@endsection