{{-- 
    VISTA: categories/show.blade.php
    PROPÓSITO: Muestra los detalles de una categoría en modo SOLO LECTURA.
    PROBLEMA ORIGINAL: Esta vista tenía un formulario de edición con @method('PUT'),
    lo que era incorrecto. El método show() es solo para consultar, no para modificar.
    SOLUCIÓN: Se reemplazó el formulario por la visualización simple de los datos.
--}}
@extends('layout')

{{-- Título de la pestaña del navegador --}}
@section('title', 'Detalle de Categoría')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detalle de Categoría</h3>
        </div>
        <div class="card-body">

            {{-- 
                Mostramos los datos de la categoría en modo lectura.
                La variable $category es inyectada automáticamente por Laravel
                gracias al Route Model Binding definido en show(categories $category).
            --}}

            {{-- ID de la categoría --}}
            <div class="mb-3">
                <strong>ID:</strong>
                <span>{{ $category->id }}</span>
            </div>

            {{-- Nombre de la categoría --}}
            <div class="mb-3">
                <strong>Nombre:</strong>
                <span>{{ $category->name }}</span>
            </div>

            {{-- Estado de la categoría --}}
            <div class="mb-3">
                <strong>Estado:</strong>
                <span>{{ $category->state }}</span>
            </div>

            {{-- Enlace para ir a editar esta categoría --}}
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">Editar</a>

            {{-- Enlace para volver al listado --}}
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Volver</a>

        </div>
    </div>
@endsection