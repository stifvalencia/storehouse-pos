{{-- 
    VISTA: categories/edit.blade.php
    PROPÓSITO: Formulario para EDITAR una categoría existente.
    Esta vista recibe la variable $category (el registro a editar) desde edit() del controlador.
    No tenía errores graves, solo se agregan comentarios y mejoras menores.
--}}
@extends('layout')

{{-- Título de la pestaña del navegador --}}
@section('title', 'Editar Categoría')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Editar Categoría</h3>
        </div>
        <div class="card-body">

            {{-- 
                El formulario envía los datos al método update() del controlador.
                route('categories.update', $category) genera la URL /categories/{id}.
                @method('PUT') simula el método PUT que espera el controlador,
                ya que los formularios HTML solo soportan GET y POST.
            --}}
            <form action="{{ route('categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Campo: Nombre, pre-llenado con el valor actual de la base de datos --}}
                <div class="form-group mb-3">
                    <label for="name">Nombre</label>
                    {{-- 
                        old('name', $category->name) muestra el valor previo si la validación falla,
                        o el valor actual de la categoría si es la primera vez que se abre el formulario.
                    --}}
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="state">Estado</label>
                    <select name="state" id="state" class="form-control @error('state') is-invalid @enderror" required>
                        <option value="active" {{ old('state', $category->state) == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('state', $category->state) == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('state')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botón de envío que llama al método update() --}}
                <button type="submit" class="btn btn-primary">Actualizar</button>

                {{-- Enlace para cancelar y volver al listado sin guardar cambios --}}
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection
