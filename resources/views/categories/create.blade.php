{{-- 
    VISTA: categories/create.blade.php
    PROPÓSITO: Formulario para CREAR una nueva categoría.
    PROBLEMA ORIGINAL: Este archivo tenía pegado el código del index (tabla con foreach),
    lo que causaba un error porque $categories no existe en este contexto (no se pasa desde create()).
    SOLUCIÓN: Se reemplazó con el formulario correcto de creación.
--}}
@extends('layout')

{{-- Título de la pestaña del navegador --}}
@section('title', 'Crear Categoría')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Crear Categoría</h3>
        </div>
        <div class="card-body">

            {{-- 
                El formulario envía los datos al método store() del controlador.
                route('categories.store') genera la URL POST /categories.
            --}}
            <form action="{{ route('categories.store') }}" method="POST">
                {{-- @csrf es obligatorio en Laravel para proteger contra ataques CSRF --}}
                @csrf

                {{-- Campo: Nombre de la categoría --}}
                <div class="form-group mb-3">
                    <label for="name">Nombre</label>
                    {{-- 
                        old('name') conserva el valor si la validación falla,
                        así el usuario no pierde lo que escribió.
                    --}}
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    {{-- Muestra el mensaje de error si el campo 'name' falla la validación --}}
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="state">Estado</label>
                    <select name="state" id="state" class="form-control @error('state') is-invalid @enderror" required>
                        <option value="" disabled selected>Seleccione un estado</option>
                        <option value="active" {{ old('state') == 'active' ? 'selected' : '' }}>Activo</option>
                        <option value="inactive" {{ old('state') == 'inactive' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                    @error('state')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Botón de envío --}}
                <button type="submit" class="btn btn-primary">Guardar</button>

                {{-- Enlace para volver al listado sin guardar nada --}}
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>

        </div>
    </div>
@endsection